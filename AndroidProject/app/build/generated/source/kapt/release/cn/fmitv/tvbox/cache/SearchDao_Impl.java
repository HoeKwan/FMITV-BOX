package cn.fmitv.tvbox.cache;

import android.database.Cursor;
import androidx.room.EntityDeletionOrUpdateAdapter;
import androidx.room.EntityInsertionAdapter;
import androidx.room.RoomDatabase;
import androidx.room.RoomSQLiteQuery;
import androidx.room.util.CursorUtil;
import androidx.room.util.DBUtil;
import androidx.sqlite.db.SupportSQLiteStatement;
import java.lang.Class;
import java.lang.Override;
import java.lang.String;
import java.lang.SuppressWarnings;
import java.util.ArrayList;
import java.util.Collections;
import java.util.List;

@SuppressWarnings({"unchecked", "deprecation"})
public final class SearchDao_Impl implements SearchDao {
  private final RoomDatabase __db;

  private final EntityInsertionAdapter<SearchHistory> __insertionAdapterOfSearchHistory;

  private final EntityDeletionOrUpdateAdapter<SearchHistory> __deletionAdapterOfSearchHistory;

  public SearchDao_Impl(RoomDatabase __db) {
    this.__db = __db;
    this.__insertionAdapterOfSearchHistory = new EntityInsertionAdapter<SearchHistory>(__db) {
      @Override
      public String createQuery() {
        return "INSERT OR ABORT INTO `t_search` (`id`,`searchKeyWords`) VALUES (nullif(?, 0),?)";
      }

      @Override
      public void bind(SupportSQLiteStatement stmt, SearchHistory value) {
        stmt.bindLong(1, value.id);
        if (value.searchKeyWords == null) {
          stmt.bindNull(2);
        } else {
          stmt.bindString(2, value.searchKeyWords);
        }
      }
    };
    this.__deletionAdapterOfSearchHistory = new EntityDeletionOrUpdateAdapter<SearchHistory>(__db) {
      @Override
      public String createQuery() {
        return "DELETE FROM `t_search` WHERE `id` = ?";
      }

      @Override
      public void bind(SupportSQLiteStatement stmt, SearchHistory value) {
        stmt.bindLong(1, value.id);
      }
    };
  }

  @Override
  public void insert(final SearchHistory trackData) {
    __db.assertNotSuspendingTransaction();
    __db.beginTransaction();
    try {
      __insertionAdapterOfSearchHistory.insert(trackData);
      __db.setTransactionSuccessful();
    } finally {
      __db.endTransaction();
    }
  }

  @Override
  public void delete(final SearchHistory trackData) {
    __db.assertNotSuspendingTransaction();
    __db.beginTransaction();
    try {
      __deletionAdapterOfSearchHistory.handle(trackData);
      __db.setTransactionSuccessful();
    } finally {
      __db.endTransaction();
    }
  }

  @Override
  public List<SearchHistory> getAll() {
    final String _sql = "SELECT * FROM T_SEARCH";
    final RoomSQLiteQuery _statement = RoomSQLiteQuery.acquire(_sql, 0);
    __db.assertNotSuspendingTransaction();
    final Cursor _cursor = DBUtil.query(__db, _statement, false, null);
    try {
      final int _cursorIndexOfId = CursorUtil.getColumnIndexOrThrow(_cursor, "id");
      final int _cursorIndexOfSearchKeyWords = CursorUtil.getColumnIndexOrThrow(_cursor, "searchKeyWords");
      final List<SearchHistory> _result = new ArrayList<SearchHistory>(_cursor.getCount());
      while(_cursor.moveToNext()) {
        final SearchHistory _item;
        _item = new SearchHistory();
        _item.id = _cursor.getInt(_cursorIndexOfId);
        if (_cursor.isNull(_cursorIndexOfSearchKeyWords)) {
          _item.searchKeyWords = null;
        } else {
          _item.searchKeyWords = _cursor.getString(_cursorIndexOfSearchKeyWords);
        }
        _result.add(_item);
      }
      return _result;
    } finally {
      _cursor.close();
      _statement.release();
    }
  }

  @Override
  public List<SearchHistory> getByKeywords(final String keyword) {
    final String _sql = "SELECT * FROM T_SEARCH WHERE searchKeyWords=?";
    final RoomSQLiteQuery _statement = RoomSQLiteQuery.acquire(_sql, 1);
    int _argIndex = 1;
    if (keyword == null) {
      _statement.bindNull(_argIndex);
    } else {
      _statement.bindString(_argIndex, keyword);
    }
    __db.assertNotSuspendingTransaction();
    final Cursor _cursor = DBUtil.query(__db, _statement, false, null);
    try {
      final int _cursorIndexOfId = CursorUtil.getColumnIndexOrThrow(_cursor, "id");
      final int _cursorIndexOfSearchKeyWords = CursorUtil.getColumnIndexOrThrow(_cursor, "searchKeyWords");
      final List<SearchHistory> _result = new ArrayList<SearchHistory>(_cursor.getCount());
      while(_cursor.moveToNext()) {
        final SearchHistory _item;
        _item = new SearchHistory();
        _item.id = _cursor.getInt(_cursorIndexOfId);
        if (_cursor.isNull(_cursorIndexOfSearchKeyWords)) {
          _item.searchKeyWords = null;
        } else {
          _item.searchKeyWords = _cursor.getString(_cursorIndexOfSearchKeyWords);
        }
        _result.add(_item);
      }
      return _result;
    } finally {
      _cursor.close();
      _statement.release();
    }
  }

  public static List<Class<?>> getRequiredConverters() {
    return Collections.emptyList();
  }
}
