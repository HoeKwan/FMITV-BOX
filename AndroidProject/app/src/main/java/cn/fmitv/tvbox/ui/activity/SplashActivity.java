package cn.fmitv.tvbox.ui.activity;

import android.Manifest;
import android.annotation.SuppressLint;
import android.content.Context;
import android.content.Intent;
import android.content.pm.ActivityInfo;
import android.content.res.Configuration;
import android.content.pm.PackageManager;
import android.net.Uri;
import android.os.Build;
import android.os.CountDownTimer;
import android.os.Handler;
import android.provider.Settings;
import android.util.DisplayMetrics;
import android.view.KeyEvent;
import android.view.View;
import android.view.inputmethod.InputMethodManager;
import android.widget.Button;
import android.widget.ImageView;
import android.widget.RelativeLayout;
import android.widget.TextView;
import android.widget.Toast;

import androidx.annotation.NonNull;

import com.google.gson.Gson;
import com.google.gson.JsonObject;

import com.lzy.okgo.OkGo;
import com.lzy.okgo.callback.AbsCallback;
import com.lzy.okgo.model.Response;
import com.orhanobut.hawk.Hawk;

import org.greenrobot.eventbus.EventBus;

import java.util.UUID;

import cn.fmitv.tvbox.R;
import cn.fmitv.tvbox.api.ApiConfig;
import cn.fmitv.tvbox.base.App;
import cn.fmitv.tvbox.base.BaseActivity;
import cn.fmitv.tvbox.data.AppDataManager;
import cn.fmitv.tvbox.server.ControlManager;
import cn.fmitv.tvbox.ui.dialog.ConfirmDialog;
import cn.fmitv.tvbox.ui.dialog.TipDialog;
import cn.fmitv.tvbox.ui.dialog.UpdateDialog;
import cn.fmitv.tvbox.ui.tv.QRCodeGen;
import cn.fmitv.tvbox.ui.tv.widget.CustomEditText;
import cn.fmitv.tvbox.util.AppManager;
import cn.fmitv.tvbox.util.DefaultConfig;
import cn.fmitv.tvbox.util.HawkConfig;
import cn.fmitv.tvbox.util.LOG;
import cn.fmitv.tvbox.util.StringUtils;
import me.jessyan.autosize.utils.AutoSizeUtils;

public class SplashActivity extends BaseActivity {
    private static final int PERMISSION_REQUEST_CODE = 0;
    private ImageView ivQRCode;
    private RelativeLayout ivQRCodeView;
    private TextView loginText;
    private TextView ivCodeText;
    private CustomEditText username;
    private CustomEditText password;
    private Button btnLogin;
    private Button btnRegist;
    private RelativeLayout rootLayout;
    public static final String mainUrl = "http://tv.fmitv.cn"; // 网站地址
    private final Handler mHandler = new Handler();
    Handler updateTimer = new Handler();
    Runnable updateExec;
    private String androidId;
    private static String deviceModel;
    private static String loginUrl;
    private static String dataUrl;
    private final Runnable mRunnable = new Runnable() {
        @SuppressLint({"DefaultLocale", "SetTextI18n"})
        @Override
        public void run() {
            mHandler.postDelayed(this, 1000);
        }
    };
    @Override
    protected int getLayoutResID() {
        return R.layout.activity_splash;
    }

    @Override
    protected void init() {
        setLoadSir(findViewById(R.id.rootLayout));
        initView();
        checkStoragePermission();
        // 获取设备信息
        androidId = Settings.Secure.getString(getContentResolver(), Settings.Secure.ANDROID_ID);
        deviceModel = Build.MODEL;
    }

    private void checkStoragePermission() {
        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.M) {
            if (checkSelfPermission(Manifest.permission.WRITE_EXTERNAL_STORAGE) != PackageManager.PERMISSION_GRANTED) {
                // 请求存储权限
                requestPermissions(new String[]{Manifest.permission.WRITE_EXTERNAL_STORAGE}, PERMISSION_REQUEST_CODE);
            } else {
                // 权限已授予
                onPermissionGranted();
            }
        } else {
            // 不需要动态请求权限
            onPermissionGranted();
        }
    }

    @Override
    public void onRequestPermissionsResult(int requestCode, @NonNull String[] permissions, @NonNull int[] grantResults) {
        super.onRequestPermissionsResult(requestCode, permissions, grantResults);

        if (requestCode == PERMISSION_REQUEST_CODE) {
            // 处理存储权限请求结果
            if (grantResults.length > 0 && grantResults[0] == PackageManager.PERMISSION_GRANTED) {
                onPermissionGranted();
            } else {
                onPermissionDenied();
            }
        }
    }

    public void onPermissionGranted() {
        if(!Loading) {
            showLoading();
        }
        initData();
    }

    public void onPermissionDenied() {
        final TipDialog[] tipDialog = {null};
        tipDialog[0] = new TipDialog(this, getString(R.string.set_permission_fail1), getString(R.string.hm_retry), getString(R.string.hm_setting), new TipDialog.OnListener() {
            @Override
            public void left() {
                if (tipDialog[0] != null && tipDialog[0].isShowing()) {
                    tipDialog[0].dismiss();
                }
                checkStoragePermission();
            }

            @Override
            public void right() {
                if (tipDialog[0] != null && tipDialog[0].isShowing()) {
                    tipDialog[0].dismiss();
                }
                startActivity(new Intent(Settings.ACTION_APPLICATION_DETAILS_SETTINGS, Uri.fromParts("package", getPackageName(), null)));
            }

            @Override
            public void cancel() {
                finish();
            }
        });
        tipDialog[0].show();
    }

    public void hideSystemKeyBoard() {
        InputMethodManager imm = (InputMethodManager) this.getSystemService(Context.INPUT_METHOD_SERVICE);
        if(imm.isActive()){
            imm.hideSoftInputFromWindow(username.getApplicationWindowToken(), InputMethodManager.RESULT_UNCHANGED_SHOWN);
        }
    }
    private CountDownTimer countDownTimer;
    private final long startTimeMillis = 10000; // 倒计时总时长，单位为毫秒
    private final long intervalMillis = 1000; // 倒计时间隔，单位为毫秒
    private void initView() {
        rootLayout = findViewById(R.id.rootLayout);
        ivQRCodeView = findViewById(R.id.ivQRCodeView);
        loginText = findViewById(R.id.loginText);
        ivQRCode = findViewById(R.id.ivQRCode);
        ivCodeText = findViewById(R.id.ivCodeText);
        username = findViewById(R.id.username);
        password = findViewById(R.id.password);
        btnLogin = findViewById(R.id.btnLogin);
        btnRegist = findViewById(R.id.btnRegist);
        if (!supportsTouch()) {
            ivQRCodeView.setVisibility(View.VISIBLE);
            loginText.setVisibility(View.GONE);
        }
        username.setOnKeyListener(new View.OnKeyListener() {
            @Override
            public boolean onKey(View v, int keyCode, KeyEvent event) {
                if(keyCode == KeyEvent.KEYCODE_ENTER){
                    hideSystemKeyBoard();
                }
                return false;
            }
        });
        btnLogin.setOnClickListener(v -> {
            btnLogin.setText(getString(R.string.sp_logging));
            login();
        });
        btnRegist.setOnKeyListener((v, keyCode, event) -> {

            if(keyCode == KeyEvent.KEYCODE_ENTER || keyCode == KeyEvent.KEYCODE_DPAD_CENTER){
                refreshQRCode(mainUrl + "/register");
                ivCodeText.setText(getString(R.string.sp_scanTip));
                countDownTimer = new CountDownTimer(startTimeMillis, intervalMillis) {
                    @Override
                    public void onTick(long millisUntilFinished) {
                        // 每次倒计时间隔执行的操作
                        btnRegist.setEnabled(false); // 在倒计时期间禁用按钮
                        btnRegist.setText(String.valueOf(millisUntilFinished / 1000)); // 设置按钮文本为剩余秒数
                    }

                    @Override
                    public void onFinish() {
                        // 倒计时结束执行的操作
                        refreshQRCode(loginUrl);
                        ivCodeText.setText(R.string.sp_scanCode);
                        btnRegist.setEnabled(true); // 启用按钮
                        btnRegist.setText(R.string.sp_register); // 恢复按钮文本
                    }
                };

                countDownTimer.start(); // 开始倒计时
            }
            return false;
        });
        btnRegist.setOnClickListener(v -> {
            // 检查设备上是否有处理该Intent的应用程序
            if (isBrowserAvailable(this)) {
                // 如果有浏览器应用，则创建Intent并启动
                Intent intent = new Intent(Intent.ACTION_VIEW, Uri.parse(mainUrl + "/register"));
                startActivity(intent);
            } else {
                // 如果没有浏览器应用，则显示Toast或执行其他适当的操作
                Toast.makeText(this, getString(R.string.sp_nobrowser), Toast.LENGTH_SHORT).show();
            }
        });

    }

    private boolean isBrowserAvailable(Context context) {
        // 检查设备上是否有处理ACTION_VIEW的应用程序
        Intent browserIntent = new Intent(Intent.ACTION_VIEW, Uri.parse("http://127.0.0.1"));
        PackageManager packageManager = context.getPackageManager();
        return browserIntent.resolveActivity(packageManager) != null;
    }

    @Override
    public void onBackPressed() {
        exit();
    }

    private void exit() {
        String tvInfo = getString(R.string.hm_exit);
        ConfirmDialog dialog = new ConfirmDialog(SplashActivity.this, tvInfo);
        dialog.setOnConfirmCallback(new Runnable() {
            @Override
            public void run() {
                AppManager.getInstance().appExit(0);
                finish();
            }
        });
        dialog.setOnCancelCallback(new Runnable() {
            @Override
            public void run() {
                dialog.dismiss();
            }
        });
        dialog.show();
    }

    @Override
    protected void onDestroy() {
        super.onDestroy();
        AppManager.getInstance().appExit(0);
        // 在Activity销毁时取消定时器
        if (updateTimer != null) {
            updateTimer.removeCallbacks(updateExec);
        }
        // 清理Handler
        updateTimer = null;
    }

    @Override
    protected void onResume() {
        super.onResume();
        mHandler.post(mRunnable);
    }

    @Override
    protected void onPause() {
        super.onPause();
        mHandler.removeCallbacksAndMessages(null);
    }


    private static int retryCount = 0;
    private static String APP_ID;
    private void initData() {
        APP_ID = Hawk.get(HawkConfig.APP_UUID, "");
        if (StringUtils.isBlank(APP_ID)) {
            APP_ID = UUID.randomUUID().toString();
            Hawk.put(HawkConfig.APP_UUID, APP_ID);
        }
        loginUrl = mainUrl + "/loginDevice/" + APP_ID;
        dataUrl = mainUrl + "/api/getloginData";
        refreshQRCode(loginUrl);

        // 创建一个Runnable，该Runnable将在每次定时器触发时运行
        updateExec = new Runnable() {
            @Override
            public void run() {
                getConfig();
                updateTimer.postDelayed(this, 2000);
                if(retryCount > 4){
                    // 失败次数过多时取消定时器
                    if (updateTimer != null) {
                        updateTimer.removeCallbacks(updateExec);
                        // 清理Handler
                        updateTimer = null;
                        showEmpty();
                        LOG.e("发生错误，重置layout");
                    }
                }
            }
        };
        updateTimer.postDelayed(updateExec, 2000);
    }

    private static boolean needLogin = false;
    private static boolean scanCode = false;
    private static boolean Loading = false;
    private void getConfig(){
        OkGo.<String>get(dataUrl)
                .headers("User-Agent", ApiConfig.get().userAgent)
                .headers("Android-Id", androidId)
                .headers("DeviceModel", deviceModel)
                .headers("UUID", APP_ID)
                .execute(new AbsCallback<String>() {
                    @Override
                    public String convertResponse(okhttp3.Response response) throws Throwable {
                        return response.body().string();
                    }

                    @Override
                    public void onSuccess(Response<String> response) {
                        try {
                            String jsonStr = response.body();
                            JsonObject infoJson = new Gson().fromJson(jsonStr, JsonObject.class);
                            String status = DefaultConfig.safeJsonString(infoJson, "status", "");
                            if ("needLogin".equals(status)) {
                                if(!needLogin){
                                    needLogin = true;
                                    if(!Loading){
                                        Loading = true;
                                        showSuccess();
                                    }
                                    rootLayout.setVisibility(View.VISIBLE);
                                }
                            } else if ("scanCode".equals(status)) {
                                if(!scanCode){
                                    scanCode = true;
                                    if(!Loading){
                                        Loading = true;
                                        showSuccess();
                                    }
                                    rootLayout.setVisibility(View.VISIBLE);
                                    ivCodeText.setText(getString(R.string.sp_scaningQR));
                                }
                            } else if ("logined".equals(status)) {
                                // 处理已登录的情况
                                String data = DefaultConfig.safeJsonString(infoJson, "data", "");
                                JsonObject dataObject = new Gson().fromJson(data, JsonObject.class);
                                String apiUrl = DefaultConfig.safeJsonString(dataObject, "apiUrl", "");
                                String userinfo = DefaultConfig.safeJsonString(dataObject, "userInfo", "");
                                if (apiUrl != null) {
                                    // 在Activity跳转时取消定时器
                                    if (updateTimer != null) {
                                        updateTimer.removeCallbacks(updateExec);
                                        // 清理Handler
                                        updateTimer = null;
                                    }
                                    Hawk.put(HawkConfig.API_URL, apiUrl);
                                    Hawk.put(HawkConfig.USER_INFO, userinfo);
                                    AppDataManager.initUserRecord();
                                    initAPIData();
                                }
                            } else {
                                retryCount = retryCount + 1;
                                LOG.e("无法解析返回数据：" + response.body());
                            }
                        } catch (Throwable th) {
                            th.printStackTrace();
                            retryCount = retryCount + 1;
                            LOG.e("无法解析数据：" + response.body());
                        }
                    }

                    @Override
                    public void onError(Response<String> response) {
                        super.onError(response);
                        retryCount = retryCount + 1;
                        LOG.e("无法获取数据："+ dataUrl + (response.getException() != null ? response.getException().getMessage() : ""));
                    }
                });
    }

    private void login(){
        String usernameValue = username.getText().toString();
        String passwordValue = password.getText().toString();

        // 发起Post请求
        OkGo.<String>post(dataUrl)
                .headers("User-Agent", ApiConfig.get().userAgent)
                .headers("Android-Id", androidId)
                .headers("DeviceModel", deviceModel)
                .headers("UUID", APP_ID)
                .params("username", usernameValue)
                .params("password", passwordValue)
                .execute(new AbsCallback<String>() {
                    @Override
                    public String convertResponse(okhttp3.Response response) throws Throwable {
                        return response.body().string();
                    }

                    @Override
                    public void onSuccess(Response<String> response) {
                        try {
                            String jsonStr = response.body();
                            JsonObject infoJson = new Gson().fromJson(jsonStr, JsonObject.class);
                            String status = DefaultConfig.safeJsonString(infoJson, "status", "");
                            String message = DefaultConfig.safeJsonString(infoJson, "message", "");
                            if ("success".equals(status)) {
                                btnLogin.setText(getString(R.string.sp_jumping));
                            } else if ("fail".equals(status)){
                                retryCount = retryCount + 1;
                                btnLogin.setText(getString(R.string.sp_login));
                                Toast.makeText(SplashActivity.this, message, Toast.LENGTH_SHORT).show();
                            } else {
                                LOG.e("无法解析返回数据：" + response.body());
                            }
                        } catch (Throwable th) {
                            th.printStackTrace();
                            retryCount = retryCount + 1;
                            LOG.e("无法解析数据：" + response.body());
                        }
                    }

                    @Override
                    public void onError(Response<String> response) {
                        super.onError(response);
                        retryCount = retryCount + 1;
                        LOG.e("无法获取数据：" + (response.getException() != null ? response.getException().getMessage() : ""));
                    }
                });
    }

    private boolean dataInitOk = false;
    private boolean jarInitOk = false;
    private void initAPIData() {
        showLoading();
        if (dataInitOk && jarInitOk) {
            jumpActivity(HomeActivity.class);
            return;
        }
        if (dataInitOk && !jarInitOk) {
            if (!ApiConfig.get().getSpider().isEmpty()) {
                ApiConfig.get().loadJar(false, ApiConfig.get().getSpider(), new ApiConfig.LoadConfigCallback() {
                    @Override
                    public void success() {
                        jarInitOk = true;
                        mHandler.postDelayed(new Runnable() {
                            @Override
                            public void run() {
                                Toast.makeText(SplashActivity.this, getString(R.string.hm_ok), Toast.LENGTH_SHORT).show();
                                initAPIData();
                            }
                        }, 50);
                    }

                    @Override
                    public void retry() {

                    }

                    @Override
                    public void error(String msg) {
                        jarInitOk = false;
                        mHandler.post(new Runnable() {
                            @Override
                            public void run() {
                                if ("".equals(msg))
                                    Toast.makeText(SplashActivity.this, getString(R.string.hm_notok), Toast.LENGTH_SHORT).show();
                                else
                                    Toast.makeText(SplashActivity.this, msg, Toast.LENGTH_SHORT).show();
                                showEmpty();
                                LOG.e("发生错误，重置layout");
                            }
                        });
                    }
                });
            }
            return;
        }
        ApiConfig.get().loadConfig(false, new ApiConfig.LoadConfigCallback() {
            TipDialog dialog = null;

            @Override
            public void retry() {
                mHandler.post(new Runnable() {
                    @Override
                    public void run() {
                        initAPIData();
                    }
                });
            }

            @Override
            public void success() {
                dataInitOk = true;
                if (ApiConfig.get().getSpider().isEmpty()) {
                    jarInitOk = true;
                }
                mHandler.postDelayed(new Runnable() {
                    @Override
                    public void run() {
                        initAPIData();
                    }
                }, 50);
            }

            @Override
            public void error(String msg) {
                if (msg.equalsIgnoreCase("-1")) {
                    mHandler.post(new Runnable() {
                        @Override
                        public void run() {
                            dataInitOk = true;
                            jarInitOk = true;
                            initAPIData();
                        }
                    });
                    return;
                }
                mHandler.post(new Runnable() {
                    @Override
                    public void run() {
                        if (dialog == null)
                            dialog = new TipDialog(SplashActivity.this, msg, getString(R.string.hm_retry), getString(R.string.hm_cancel), new TipDialog.OnListener() {
                                @Override
                                public void left() {
                                    mHandler.post(new Runnable() {
                                        @Override
                                        public void run() {
                                            initAPIData();
                                            dialog.hide();
                                        }
                                    });
                                }

                                @Override
                                public void right() {
                                    dataInitOk = true;
                                    jarInitOk = true;
                                    mHandler.post(new Runnable() {
                                        @Override
                                        public void run() {
                                            dialog.hide();
                                            finish();
                                        }
                                    });
                                }

                                @Override
                                public void cancel() {
                                    dataInitOk = true;
                                    jarInitOk = true;
                                    mHandler.post(new Runnable() {
                                        @Override
                                        public void run() {
                                            dialog.hide();
                                            finish();
                                        }
                                    });
                                }
                            });
                        if (!dialog.isShowing())
                            dialog.show();
                    }
                });
            }
        });
    }

    private void refreshQRCode(String url) {
        ivQRCode.setImageBitmap(QRCodeGen.generateBitmap(url, AutoSizeUtils.mm2px(this, 300), AutoSizeUtils.mm2px(this, 300), 4));
    }


}