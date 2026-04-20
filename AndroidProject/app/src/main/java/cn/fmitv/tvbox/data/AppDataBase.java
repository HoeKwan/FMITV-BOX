package cn.fmitv.tvbox.data;

import androidx.room.Database;
import androidx.room.RoomDatabase;

import cn.fmitv.tvbox.cache.Cache;
import cn.fmitv.tvbox.cache.CacheDao;
import cn.fmitv.tvbox.cache.SearchDao;
import cn.fmitv.tvbox.cache.SearchHistory;
import cn.fmitv.tvbox.cache.StorageDrive;
import cn.fmitv.tvbox.cache.StorageDriveDao;
import cn.fmitv.tvbox.cache.VodCollect;
import cn.fmitv.tvbox.cache.VodCollectDao;
import cn.fmitv.tvbox.cache.VodRecord;
import cn.fmitv.tvbox.cache.VodRecordDao;


/**
 * 类描述:
 *
 * @author pj567
 * @since 2020/5/15
 */
@Database(entities = {Cache.class, VodRecord.class, VodCollect.class, StorageDrive.class, SearchHistory.class}, version = 3)
public abstract class AppDataBase extends RoomDatabase {
    public abstract CacheDao getCacheDao();

    public abstract VodRecordDao getVodRecordDao();

    public abstract VodCollectDao getVodCollectDao();

    public abstract StorageDriveDao getStorageDriveDao();

    public abstract SearchDao getSearchDao();
}
