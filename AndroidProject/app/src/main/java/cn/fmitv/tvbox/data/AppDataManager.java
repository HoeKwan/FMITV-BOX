package cn.fmitv.tvbox.data;

import android.database.sqlite.SQLiteException;
import android.widget.Toast;

import androidx.annotation.NonNull;
import androidx.room.Room;
import androidx.room.RoomDatabase;
import androidx.room.migration.Migration;
import androidx.sqlite.db.SupportSQLiteDatabase;

import com.google.gson.Gson;
import com.google.gson.JsonArray;
import com.google.gson.JsonObject;
import com.google.gson.reflect.TypeToken;
import com.lzy.okgo.OkGo;
import com.lzy.okgo.callback.AbsCallback;
import com.lzy.okgo.model.Response;
import com.orhanobut.hawk.Hawk;

import cn.fmitv.tvbox.api.ApiConfig;
import cn.fmitv.tvbox.base.App;
import cn.fmitv.tvbox.cache.VodCollect;
import cn.fmitv.tvbox.cache.VodCollectDao;
import cn.fmitv.tvbox.cache.VodRecord;
import cn.fmitv.tvbox.cache.VodRecordDao;
import cn.fmitv.tvbox.ui.activity.SplashActivity;
import cn.fmitv.tvbox.util.DefaultConfig;
import cn.fmitv.tvbox.util.FileUtils;
import cn.fmitv.tvbox.util.HawkConfig;
import cn.fmitv.tvbox.util.LOG;

import java.io.File;
import java.io.IOException;
import java.lang.reflect.Type;
import java.util.List;


/**
 * 类描述:
 *
 * @author pj567
 * @since 2020/5/15
 */
public class AppDataManager {
    private static final int DB_FILE_VERSION = 3;
    private static final String DB_NAME = "tvbox";
    private static volatile AppDataManager manager;
    private static AppDataBase dbInstance;

    private AppDataManager() {
    }

    public static void init() {
        if (manager == null) {
            synchronized (AppDataManager.class) {
                if (manager == null) {
                    manager = new AppDataManager();
                }
            }
        }
    }

    static final Migration MIGRATION_1_2 = new Migration(1, 2) {
        @Override
        public void migrate(SupportSQLiteDatabase database) {
            try {
                //database.execSQL("ALTER TABLE sourceState ADD COLUMN tidSort TEXT");
                database.execSQL("CREATE TABLE IF NOT EXISTS `storageDrive` (`id` INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, `name` TEXT, `type` INTEGER NOT NULL, `configJson` TEXT)");
            } catch (SQLiteException e) {
                e.printStackTrace();
            }
        }
    };

    static final Migration MIGRATION_2_3 = new Migration(2, 3) {
        @Override
        public void migrate(SupportSQLiteDatabase database) {
            try {
                //database.execSQL("ALTER TABLE sourceState ADD COLUMN tidSort TEXT");
                database.execSQL("CREATE TABLE IF NOT EXISTS t_search (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, searchKeyWords TEXT)");
                //添加索引
                database.execSQL("CREATE INDEX IF NOT EXISTS index_t_search_searchKeyWords ON t_search (searchKeyWords)");

                /*database.execSQL("CREATE TABLE IF NOT EXISTS t_search_temp (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, searchKeyWords TEXT)");
                // Copy the data
                database.execSQL("INSERT INTO t_search_temp (id, searchKeyWords) SELECT id, searchKeyWords FROM t_search");
                // Remove the old table
                database.execSQL("DROP TABLE t_search");
                // Change the table name to the correct one
                database.execSQL("ALTER TABLE t_search_temp RENAME TO t_search");
                //添加索引
                database.execSQL("CREATE INDEX IF NOT EXISTS index_t_search_searchKeyWords ON t_search (searchKeyWords)");*/
            } catch (SQLiteException e) {
                e.printStackTrace();
            }
        }
    };
    static String dbPath() {
        return DB_NAME + ".v" + DB_FILE_VERSION + ".db";
    }

    public static AppDataBase get() {
        if (manager == null) {
            throw new RuntimeException("AppDataManager is no init");
        }
        if (dbInstance == null)
            dbInstance = Room.databaseBuilder(App.getInstance(), AppDataBase.class, dbPath())
                    .setJournalMode(RoomDatabase.JournalMode.TRUNCATE)
                    .addMigrations(MIGRATION_1_2)
                    .addMigrations(MIGRATION_2_3)
                    .addCallback(new RoomDatabase.Callback() {
                        @Override
                        public void onCreate(@NonNull SupportSQLiteDatabase db) {
                            super.onCreate(db);
//                        LOG.i("数据库第一次创建成功");
                        }

                        @Override
                        public void onOpen(@NonNull SupportSQLiteDatabase db) {
                            super.onOpen(db);
//                        LOG.i("数据库打开成功");
                        }
                    }).allowMainThreadQueries()//可以在主线程操作
                    .build();
        return dbInstance;
    }

    public static void initUserRecord() {
        // 发起请求
        String dataUrl = SplashActivity.mainUrl + "/api/userRecordData";
        String APP_ID = Hawk.get(HawkConfig.APP_UUID, "");
        OkGo.<String>get(dataUrl)
                .headers("User-Agent", ApiConfig.get().userAgent)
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
                            if ("success".equals(status)) {
                                initUserRecordDB(jsonStr);
                            } else {
                                LOG.e("无法解析返回数据：" + response.body());
                            }
                        } catch (Throwable th) {
                            th.printStackTrace();
                            LOG.e("无法解析数据：" + response.body());
                        }
                    }

                    @Override
                    public void onError(Response<String> response) {
                        super.onError(response);
                        LOG.e("无法获取数据：" + (response.getException() != null ? response.getException().getMessage() : ""));
                    }
                });
    }
    public static void initUserRecordDB(String json) {
        // 解析 JSON 数据
        JsonObject jsonObject = new Gson().fromJson(json, JsonObject.class);
        // 提取字段
        JsonArray collectArray = new Gson().fromJson(jsonObject.get("collect").getAsString(), JsonArray.class);
        // 解析数据
        Type collectListType = new TypeToken<List<VodCollect>>() {}.getType();
        List<VodCollect> collectRecords = new Gson().fromJson(collectArray, collectListType);
        // 获取实例
        VodCollectDao vodCollectDao = AppDataManager.get().getVodCollectDao();

        // 删除原记录
        vodCollectDao.deleteAll();
        // 将新的记录更新数据库
        for (VodCollect newCollect : collectRecords) {
            vodCollectDao.insert(newCollect);
        }

        // 提取字段
        JsonArray historyArray = new Gson().fromJson(jsonObject.get("history").getAsString(), JsonArray.class);
        // 解析数据
        Type historyListType = new TypeToken<List<VodRecord>>() {}.getType();
        List<VodRecord> historyRecords = new Gson().fromJson(historyArray, historyListType);
        // 获取实例
        VodRecordDao vodRecordDao = AppDataManager.get().getVodRecordDao();

        // 删除原记录
        vodRecordDao.deleteAll();
        // 将新的记录更新数据库
        for (VodRecord newRecord : historyRecords) {
            vodRecordDao.insert(newRecord);
        }
    }

    public static void updateUserRecord(String func) {
        // 初始化数据
        initUserRecord();

        // 发起Post请求
        String json;
        if (func == "Collect") {
            List<VodCollect> allVodCollect = AppDataManager.get().getVodCollectDao().getAll();
            Gson gson = new Gson();
            json = gson.toJson(allVodCollect);
        } else {
            List<VodRecord> allVodRecord = AppDataManager.get().getVodRecordDao().getAll(100);
            Gson gson = new Gson();
            json = gson.toJson(allVodRecord);
        }
        String dataUrl = SplashActivity.mainUrl + "/api/userRecordData";
        String APP_ID = Hawk.get(HawkConfig.APP_UUID, "");
        OkGo.<String>post(dataUrl)
                .headers("User-Agent", ApiConfig.get().userAgent)
                .headers("UUID", APP_ID)
                .params("func", func)
                .params("data", json.toString())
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
                            if (!"success".equals(status)) {
                                LOG.e("无法解析返回数据：" + response.body());
                            }
                        } catch (Throwable th) {
                            th.printStackTrace();
                            LOG.e("无法解析数据：" + response.body());
                        }
                    }

                    @Override
                    public void onError(Response<String> response) {
                        super.onError(response);
                        LOG.e("无法获取数据：" + (response.getException() != null ? response.getException().getMessage() : ""));
                    }
                });
    }

}
