package cn.fmitv.tvbox.base;

import android.content.Context;
import android.os.Environment;
import android.util.DisplayMetrics;
import android.util.Log;

import androidx.multidex.MultiDexApplication;
import com.github.catvod.crawler.JsLoader;
import cn.fmitv.tvbox.R;
import cn.fmitv.tvbox.callback.EmptyCallback;
import cn.fmitv.tvbox.callback.LoadingCallback;
import cn.fmitv.tvbox.data.AppDataManager;
import cn.fmitv.tvbox.server.ControlManager;
import cn.fmitv.tvbox.util.EpgUtil;
import cn.fmitv.tvbox.util.FileUtils;
import cn.fmitv.tvbox.util.HawkConfig;
import cn.fmitv.tvbox.util.LocaleHelper;
import cn.fmitv.tvbox.util.LOG;
import cn.fmitv.tvbox.util.OkGoHelper;
import cn.fmitv.tvbox.util.PlayerHelper;
import com.kingja.loadsir.core.LoadSir;
import com.orhanobut.hawk.Hawk;
import com.whl.quickjs.android.QuickJSLoader;
import java.io.File;

import io.github.inflationx.calligraphy3.CalligraphyConfig;
import io.github.inflationx.calligraphy3.CalligraphyInterceptor;
import io.github.inflationx.viewpump.ViewPump;
import me.jessyan.autosize.AutoSizeConfig;
import me.jessyan.autosize.unit.Subunits;

/**
 * @author pj567
 * @date :2020/12/17
 * @description:
 */
public class App extends MultiDexApplication {
    private static App instance;
    public static float aspectRatio = -1;
    private static String dashData;
    public static ViewPump viewPump = null;
    
    @Override
    public void onCreate() {
        super.onCreate();
        instance = this;
        aspectRatio = getaspectRatio(getApplicationContext());
        initParams();
        // takagen99 : Initialize Locale
        initLocale();
        // OKGo
        OkGoHelper.init();
        // Get EPG Info
        EpgUtil.init();
        // 初始化Web服务器
        ControlManager.init(this);
        //初始化数据库
        AppDataManager.init();
        LoadSir.beginBuilder()
                .addCallback(new EmptyCallback())
                .addCallback(new LoadingCallback())
                .commit();
        AutoSizeConfig.getInstance().setCustomFragment(true).getUnitsManager()
                .setSupportDP(false)
                .setSupportSP(false)
                .setSupportSubunits(Subunits.MM);
        PlayerHelper.init();

        // Delete Cache
        /*File dir = getCacheDir();
        FileUtils.recursiveDelete(dir);
        dir = getExternalCacheDir();
        FileUtils.recursiveDelete(dir);*/

        FileUtils.cleanPlayerCache();

        // Add JS support
        QuickJSLoader.init();

        // add font support, my tv embed font not include emoji
        String extStorageDir = Environment.getExternalStorageDirectory().getAbsolutePath();
        File fontFile = new File(extStorageDir + "/tvbox.ttf");
        if (fontFile.exists()) {
            viewPump = ViewPump.builder()
                    .addInterceptor(new CalligraphyInterceptor(
                            new CalligraphyConfig.Builder()
                                    .setDefaultFontPath(fontFile.getAbsolutePath())
                                    .setFontAttrId(R.attr.fontPath)
                                    .build()))
                    .build();
        }
    }
    private void initParams() {
        // Hawk
        Hawk.init(this).build();
        Hawk.put(HawkConfig.DEBUG_OPEN, false);

        // 首页选项
        putDefault(HawkConfig.HOME_SHOW_SOURCE, true);       //数据源显示: true=开启, false=关闭
        putDefault(HawkConfig.HOME_SEARCH_POSITION, false);  //按钮位置-搜索: true=上方, false=下方
        putDefault(HawkConfig.HOME_PROFILE_POSITION, true);  //按钮位置-个人: true=上方, false=下方
        putDefault(HawkConfig.HOME_REC, 1);                  //推荐: 0=豆瓣热播, 1=站点推荐, 2=观看历史
        putDefault(HawkConfig.HOME_NUM, 4);                  //历史条数: 0=20条, 1=40条, 2=60条, 3=80条, 4=100条
        // 播放器选项
        putDefault(HawkConfig.PLAY_SCALE, 0);                //画面缩放: 0=默认, 1=16:9, 2=4:3, 3=填充, 4=原始, 5=裁剪
        putDefault(HawkConfig.PLAY_TYPE, 1);                 //播放器: 0=系统, 1=IJK, 2=Exo, 3=MX, 4=Reex, 5=Kodi
        putDefault(HawkConfig.IJK_CODEC, "硬解码");           //IJK解码: 软解码, 硬解码
        // 系统选项
        putDefault(HawkConfig.HOME_LOCALE, 0);               //语言: 0=简体, 1=香港繁体, 2=台湾繁体
        putDefault(HawkConfig.THEME_SELECT, 0);              // 主题：0=红色，1=浅蓝，2=深蓝，3=橙色，4=黄色，5=紫色，6=粉色
        putDefault(HawkConfig.DOH_URL, 0);                   //安全DNS: 0=关闭, 1=腾讯, 2=阿里, 3=360, 4=Google, 5=AdGuard, 6=Quad9

    }

    public static float getaspectRatio(Context context) {
        // 获取屏幕尺寸和方向
        DisplayMetrics displayMetrics = context.getResources().getDisplayMetrics();
        int screenWidthPx = displayMetrics.widthPixels;
        int screenHeightPx = displayMetrics.heightPixels;

        // 计算屏幕宽高比例
        float aspectRatio = (float) screenWidthPx / screenHeightPx;
        // 宽高比例
        return aspectRatio;
    }

    public static boolean isFoldableScreen(Context context) {
        // 获取屏幕尺寸和方向
        DisplayMetrics displayMetrics = context.getResources().getDisplayMetrics();
        int screenWidthPx = displayMetrics.widthPixels;
        int screenHeightPx = displayMetrics.heightPixels;

        // 计算屏幕宽高比例
        float aspectRatio = (float) screenWidthPx / screenHeightPx;

        // 在这里设置折叠屏的宽高比例范围
        float minAspectRatio = 0.8f; // 最小宽高比例
        float maxAspectRatio = 1.3f; // 最大宽高比例
        // 如果宽高比例符合指定的范围，则返回 true
        return aspectRatio >= minAspectRatio && aspectRatio <= maxAspectRatio;
    }

    private void initLocale() {
        int homeLocale = Hawk.get(HawkConfig.HOME_LOCALE, 0);
        switch (homeLocale) {
            case 1:
                LocaleHelper.setLocale(App.this, "hk");
                break;
            case 2:
                LocaleHelper.setLocale(App.this, "tw");
                break;
            default:
                LocaleHelper.setLocale(App.this, "");
                break;
        }
    }


    public static App getInstance() {
        return instance;
    }

    private void putDefault(String key, Object value) {
        if (!Hawk.contains(key)) {
            Hawk.put(key, value);
        }
    }

    @Override
    public void onTerminate() {
        super.onTerminate();
        JsLoader.load();
    }

    public void setDashData(String data) {
        dashData = data;
    }
    public String getDashData() {
        return dashData;
    }
}
