package cn.fmitv.tvbox.data;

import androidx.annotation.NonNull;
import androidx.room.DatabaseConfiguration;
import androidx.room.InvalidationTracker;
import androidx.room.RoomOpenHelper;
import androidx.room.RoomOpenHelper.Delegate;
import androidx.room.RoomOpenHelper.ValidationResult;
import androidx.room.migration.AutoMigrationSpec;
import androidx.room.migration.Migration;
import androidx.room.util.DBUtil;
import androidx.room.util.TableInfo;
import androidx.room.util.TableInfo.Column;
import androidx.room.util.TableInfo.ForeignKey;
import androidx.room.util.TableInfo.Index;
import androidx.sqlite.db.SupportSQLiteDatabase;
import androidx.sqlite.db.SupportSQLiteOpenHelper;
import androidx.sqlite.db.SupportSQLiteOpenHelper.Callback;
import androidx.sqlite.db.SupportSQLiteOpenHelper.Configuration;
import cn.fmitv.tvbox.cache.CacheDao;
import cn.fmitv.tvbox.cache.CacheDao_Impl;
import cn.fmitv.tvbox.cache.SearchDao;
import cn.fmitv.tvbox.cache.SearchDao_Impl;
import cn.fmitv.tvbox.cache.StorageDriveDao;
import cn.fmitv.tvbox.cache.StorageDriveDao_Impl;
import cn.fmitv.tvbox.cache.VodCollectDao;
import cn.fmitv.tvbox.cache.VodCollectDao_Impl;
import cn.fmitv.tvbox.cache.VodRecordDao;
import cn.fmitv.tvbox.cache.VodRecordDao_Impl;
import java.lang.Class;
import java.lang.Override;
import java.lang.String;
import java.lang.SuppressWarnings;
import java.util.Arrays;
import java.util.HashMap;
import java.util.HashSet;
import java.util.List;
import java.util.Map;
import java.util.Set;

@SuppressWarnings({"unchecked", "deprecation"})
public final class AppDataBase_Impl extends AppDataBase {
  private volatile CacheDao _cacheDao;

  private volatile VodRecordDao _vodRecordDao;

  private volatile VodCollectDao _vodCollectDao;

  private volatile StorageDriveDao _storageDriveDao;

  private volatile SearchDao _searchDao;

  @Override
  protected SupportSQLiteOpenHelper createOpenHelper(DatabaseConfiguration configuration) {
    final SupportSQLiteOpenHelper.Callback _openCallback = new RoomOpenHelper(configuration, new RoomOpenHelper.Delegate(3) {
      @Override
      public void createAllTables(SupportSQLiteDatabase _db) {
        _db.execSQL("CREATE TABLE IF NOT EXISTS `cache` (`key` TEXT NOT NULL, `data` BLOB, PRIMARY KEY(`key`))");
        _db.execSQL("CREATE TABLE IF NOT EXISTS `vodRecord` (`id` INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, `vodId` TEXT, `updateTime` INTEGER NOT NULL, `sourceKey` TEXT, `dataJson` TEXT)");
        _db.execSQL("CREATE TABLE IF NOT EXISTS `vodCollect` (`id` INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, `vodId` TEXT, `updateTime` INTEGER NOT NULL, `sourceKey` TEXT, `name` TEXT, `pic` TEXT)");
        _db.execSQL("CREATE TABLE IF NOT EXISTS `storageDrive` (`id` INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, `name` TEXT, `type` INTEGER NOT NULL, `configJson` TEXT)");
        _db.execSQL("CREATE TABLE IF NOT EXISTS `t_search` (`id` INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, `searchKeyWords` TEXT)");
        _db.execSQL("CREATE INDEX IF NOT EXISTS `index_t_search_searchKeyWords` ON `t_search` (`searchKeyWords`)");
        _db.execSQL("CREATE TABLE IF NOT EXISTS room_master_table (id INTEGER PRIMARY KEY,identity_hash TEXT)");
        _db.execSQL("INSERT OR REPLACE INTO room_master_table (id,identity_hash) VALUES(42, 'a6da0d26156a50aafc04c72a03ea0f93')");
      }

      @Override
      public void dropAllTables(SupportSQLiteDatabase _db) {
        _db.execSQL("DROP TABLE IF EXISTS `cache`");
        _db.execSQL("DROP TABLE IF EXISTS `vodRecord`");
        _db.execSQL("DROP TABLE IF EXISTS `vodCollect`");
        _db.execSQL("DROP TABLE IF EXISTS `storageDrive`");
        _db.execSQL("DROP TABLE IF EXISTS `t_search`");
        if (mCallbacks != null) {
          for (int _i = 0, _size = mCallbacks.size(); _i < _size; _i++) {
            mCallbacks.get(_i).onDestructiveMigration(_db);
          }
        }
      }

      @Override
      public void onCreate(SupportSQLiteDatabase _db) {
        if (mCallbacks != null) {
          for (int _i = 0, _size = mCallbacks.size(); _i < _size; _i++) {
            mCallbacks.get(_i).onCreate(_db);
          }
        }
      }

      @Override
      public void onOpen(SupportSQLiteDatabase _db) {
        mDatabase = _db;
        internalInitInvalidationTracker(_db);
        if (mCallbacks != null) {
          for (int _i = 0, _size = mCallbacks.size(); _i < _size; _i++) {
            mCallbacks.get(_i).onOpen(_db);
          }
        }
      }

      @Override
      public void onPreMigrate(SupportSQLiteDatabase _db) {
        DBUtil.dropFtsSyncTriggers(_db);
      }

      @Override
      public void onPostMigrate(SupportSQLiteDatabase _db) {
      }

      @Override
      public RoomOpenHelper.ValidationResult onValidateSchema(SupportSQLiteDatabase _db) {
        final HashMap<String, TableInfo.Column> _columnsCache = new HashMap<String, TableInfo.Column>(2);
        _columnsCache.put("key", new TableInfo.Column("key", "TEXT", true, 1, null, TableInfo.CREATED_FROM_ENTITY));
        _columnsCache.put("data", new TableInfo.Column("data", "BLOB", false, 0, null, TableInfo.CREATED_FROM_ENTITY));
        final HashSet<TableInfo.ForeignKey> _foreignKeysCache = new HashSet<TableInfo.ForeignKey>(0);
        final HashSet<TableInfo.Index> _indicesCache = new HashSet<TableInfo.Index>(0);
        final TableInfo _infoCache = new TableInfo("cache", _columnsCache, _foreignKeysCache, _indicesCache);
        final TableInfo _existingCache = TableInfo.read(_db, "cache");
        if (! _infoCache.equals(_existingCache)) {
          return new RoomOpenHelper.ValidationResult(false, "cache(cn.fmitv.tvbox.cache.Cache).\n"
                  + " Expected:\n" + _infoCache + "\n"
                  + " Found:\n" + _existingCache);
        }
        final HashMap<String, TableInfo.Column> _columnsVodRecord = new HashMap<String, TableInfo.Column>(5);
        _columnsVodRecord.put("id", new TableInfo.Column("id", "INTEGER", true, 1, null, TableInfo.CREATED_FROM_ENTITY));
        _columnsVodRecord.put("vodId", new TableInfo.Column("vodId", "TEXT", false, 0, null, TableInfo.CREATED_FROM_ENTITY));
        _columnsVodRecord.put("updateTime", new TableInfo.Column("updateTime", "INTEGER", true, 0, null, TableInfo.CREATED_FROM_ENTITY));
        _columnsVodRecord.put("sourceKey", new TableInfo.Column("sourceKey", "TEXT", false, 0, null, TableInfo.CREATED_FROM_ENTITY));
        _columnsVodRecord.put("dataJson", new TableInfo.Column("dataJson", "TEXT", false, 0, null, TableInfo.CREATED_FROM_ENTITY));
        final HashSet<TableInfo.ForeignKey> _foreignKeysVodRecord = new HashSet<TableInfo.ForeignKey>(0);
        final HashSet<TableInfo.Index> _indicesVodRecord = new HashSet<TableInfo.Index>(0);
        final TableInfo _infoVodRecord = new TableInfo("vodRecord", _columnsVodRecord, _foreignKeysVodRecord, _indicesVodRecord);
        final TableInfo _existingVodRecord = TableInfo.read(_db, "vodRecord");
        if (! _infoVodRecord.equals(_existingVodRecord)) {
          return new RoomOpenHelper.ValidationResult(false, "vodRecord(cn.fmitv.tvbox.cache.VodRecord).\n"
                  + " Expected:\n" + _infoVodRecord + "\n"
                  + " Found:\n" + _existingVodRecord);
        }
        final HashMap<String, TableInfo.Column> _columnsVodCollect = new HashMap<String, TableInfo.Column>(6);
        _columnsVodCollect.put("id", new TableInfo.Column("id", "INTEGER", true, 1, null, TableInfo.CREATED_FROM_ENTITY));
        _columnsVodCollect.put("vodId", new TableInfo.Column("vodId", "TEXT", false, 0, null, TableInfo.CREATED_FROM_ENTITY));
        _columnsVodCollect.put("updateTime", new TableInfo.Column("updateTime", "INTEGER", true, 0, null, TableInfo.CREATED_FROM_ENTITY));
        _columnsVodCollect.put("sourceKey", new TableInfo.Column("sourceKey", "TEXT", false, 0, null, TableInfo.CREATED_FROM_ENTITY));
        _columnsVodCollect.put("name", new TableInfo.Column("name", "TEXT", false, 0, null, TableInfo.CREATED_FROM_ENTITY));
        _columnsVodCollect.put("pic", new TableInfo.Column("pic", "TEXT", false, 0, null, TableInfo.CREATED_FROM_ENTITY));
        final HashSet<TableInfo.ForeignKey> _foreignKeysVodCollect = new HashSet<TableInfo.ForeignKey>(0);
        final HashSet<TableInfo.Index> _indicesVodCollect = new HashSet<TableInfo.Index>(0);
        final TableInfo _infoVodCollect = new TableInfo("vodCollect", _columnsVodCollect, _foreignKeysVodCollect, _indicesVodCollect);
        final TableInfo _existingVodCollect = TableInfo.read(_db, "vodCollect");
        if (! _infoVodCollect.equals(_existingVodCollect)) {
          return new RoomOpenHelper.ValidationResult(false, "vodCollect(cn.fmitv.tvbox.cache.VodCollect).\n"
                  + " Expected:\n" + _infoVodCollect + "\n"
                  + " Found:\n" + _existingVodCollect);
        }
        final HashMap<String, TableInfo.Column> _columnsStorageDrive = new HashMap<String, TableInfo.Column>(4);
        _columnsStorageDrive.put("id", new TableInfo.Column("id", "INTEGER", true, 1, null, TableInfo.CREATED_FROM_ENTITY));
        _columnsStorageDrive.put("name", new TableInfo.Column("name", "TEXT", false, 0, null, TableInfo.CREATED_FROM_ENTITY));
        _columnsStorageDrive.put("type", new TableInfo.Column("type", "INTEGER", true, 0, null, TableInfo.CREATED_FROM_ENTITY));
        _columnsStorageDrive.put("configJson", new TableInfo.Column("configJson", "TEXT", false, 0, null, TableInfo.CREATED_FROM_ENTITY));
        final HashSet<TableInfo.ForeignKey> _foreignKeysStorageDrive = new HashSet<TableInfo.ForeignKey>(0);
        final HashSet<TableInfo.Index> _indicesStorageDrive = new HashSet<TableInfo.Index>(0);
        final TableInfo _infoStorageDrive = new TableInfo("storageDrive", _columnsStorageDrive, _foreignKeysStorageDrive, _indicesStorageDrive);
        final TableInfo _existingStorageDrive = TableInfo.read(_db, "storageDrive");
        if (! _infoStorageDrive.equals(_existingStorageDrive)) {
          return new RoomOpenHelper.ValidationResult(false, "storageDrive(cn.fmitv.tvbox.cache.StorageDrive).\n"
                  + " Expected:\n" + _infoStorageDrive + "\n"
                  + " Found:\n" + _existingStorageDrive);
        }
        final HashMap<String, TableInfo.Column> _columnsTSearch = new HashMap<String, TableInfo.Column>(2);
        _columnsTSearch.put("id", new TableInfo.Column("id", "INTEGER", true, 1, null, TableInfo.CREATED_FROM_ENTITY));
        _columnsTSearch.put("searchKeyWords", new TableInfo.Column("searchKeyWords", "TEXT", false, 0, null, TableInfo.CREATED_FROM_ENTITY));
        final HashSet<TableInfo.ForeignKey> _foreignKeysTSearch = new HashSet<TableInfo.ForeignKey>(0);
        final HashSet<TableInfo.Index> _indicesTSearch = new HashSet<TableInfo.Index>(1);
        _indicesTSearch.add(new TableInfo.Index("index_t_search_searchKeyWords", false, Arrays.asList("searchKeyWords"), Arrays.asList("ASC")));
        final TableInfo _infoTSearch = new TableInfo("t_search", _columnsTSearch, _foreignKeysTSearch, _indicesTSearch);
        final TableInfo _existingTSearch = TableInfo.read(_db, "t_search");
        if (! _infoTSearch.equals(_existingTSearch)) {
          return new RoomOpenHelper.ValidationResult(false, "t_search(cn.fmitv.tvbox.cache.SearchHistory).\n"
                  + " Expected:\n" + _infoTSearch + "\n"
                  + " Found:\n" + _existingTSearch);
        }
        return new RoomOpenHelper.ValidationResult(true, null);
      }
    }, "a6da0d26156a50aafc04c72a03ea0f93", "4f4815f34b77081dc32af6ef51384875");
    final SupportSQLiteOpenHelper.Configuration _sqliteConfig = SupportSQLiteOpenHelper.Configuration.builder(configuration.context)
        .name(configuration.name)
        .callback(_openCallback)
        .build();
    final SupportSQLiteOpenHelper _helper = configuration.sqliteOpenHelperFactory.create(_sqliteConfig);
    return _helper;
  }

  @Override
  protected InvalidationTracker createInvalidationTracker() {
    final HashMap<String, String> _shadowTablesMap = new HashMap<String, String>(0);
    HashMap<String, Set<String>> _viewTables = new HashMap<String, Set<String>>(0);
    return new InvalidationTracker(this, _shadowTablesMap, _viewTables, "cache","vodRecord","vodCollect","storageDrive","t_search");
  }

  @Override
  public void clearAllTables() {
    super.assertNotMainThread();
    final SupportSQLiteDatabase _db = super.getOpenHelper().getWritableDatabase();
    try {
      super.beginTransaction();
      _db.execSQL("DELETE FROM `cache`");
      _db.execSQL("DELETE FROM `vodRecord`");
      _db.execSQL("DELETE FROM `vodCollect`");
      _db.execSQL("DELETE FROM `storageDrive`");
      _db.execSQL("DELETE FROM `t_search`");
      super.setTransactionSuccessful();
    } finally {
      super.endTransaction();
      _db.query("PRAGMA wal_checkpoint(FULL)").close();
      if (!_db.inTransaction()) {
        _db.execSQL("VACUUM");
      }
    }
  }

  @Override
  protected Map<Class<?>, List<Class<?>>> getRequiredTypeConverters() {
    final HashMap<Class<?>, List<Class<?>>> _typeConvertersMap = new HashMap<Class<?>, List<Class<?>>>();
    _typeConvertersMap.put(CacheDao.class, CacheDao_Impl.getRequiredConverters());
    _typeConvertersMap.put(VodRecordDao.class, VodRecordDao_Impl.getRequiredConverters());
    _typeConvertersMap.put(VodCollectDao.class, VodCollectDao_Impl.getRequiredConverters());
    _typeConvertersMap.put(StorageDriveDao.class, StorageDriveDao_Impl.getRequiredConverters());
    _typeConvertersMap.put(SearchDao.class, SearchDao_Impl.getRequiredConverters());
    return _typeConvertersMap;
  }

  @Override
  public Set<Class<? extends AutoMigrationSpec>> getRequiredAutoMigrationSpecs() {
    final HashSet<Class<? extends AutoMigrationSpec>> _autoMigrationSpecsSet = new HashSet<Class<? extends AutoMigrationSpec>>();
    return _autoMigrationSpecsSet;
  }

  @Override
  public List<Migration> getAutoMigrations(
      @NonNull Map<Class<? extends AutoMigrationSpec>, AutoMigrationSpec> autoMigrationSpecsMap) {
    return Arrays.asList();
  }

  @Override
  public CacheDao getCacheDao() {
    if (_cacheDao != null) {
      return _cacheDao;
    } else {
      synchronized(this) {
        if(_cacheDao == null) {
          _cacheDao = new CacheDao_Impl(this);
        }
        return _cacheDao;
      }
    }
  }

  @Override
  public VodRecordDao getVodRecordDao() {
    if (_vodRecordDao != null) {
      return _vodRecordDao;
    } else {
      synchronized(this) {
        if(_vodRecordDao == null) {
          _vodRecordDao = new VodRecordDao_Impl(this);
        }
        return _vodRecordDao;
      }
    }
  }

  @Override
  public VodCollectDao getVodCollectDao() {
    if (_vodCollectDao != null) {
      return _vodCollectDao;
    } else {
      synchronized(this) {
        if(_vodCollectDao == null) {
          _vodCollectDao = new VodCollectDao_Impl(this);
        }
        return _vodCollectDao;
      }
    }
  }

  @Override
  public StorageDriveDao getStorageDriveDao() {
    if (_storageDriveDao != null) {
      return _storageDriveDao;
    } else {
      synchronized(this) {
        if(_storageDriveDao == null) {
          _storageDriveDao = new StorageDriveDao_Impl(this);
        }
        return _storageDriveDao;
      }
    }
  }

  @Override
  public SearchDao getSearchDao() {
    if (_searchDao != null) {
      return _searchDao;
    } else {
      synchronized(this) {
        if(_searchDao == null) {
          _searchDao = new SearchDao_Impl(this);
        }
        return _searchDao;
      }
    }
  }
}
