package cn.fmitv.tvbox.cache;

import androidx.room.Dao;
import androidx.room.Delete;
import androidx.room.Insert;
import androidx.room.OnConflictStrategy;
import androidx.room.Query;

import java.util.List;

/**
 * @author pj567
 * @date :2021/1/7
 * @description:
 */
@Dao
public interface VodRecordDao {
    @Insert(onConflict = OnConflictStrategy.REPLACE)
    long insert(VodRecord record);

    @Query("select * from vodRecord order by updateTime desc limit :size")
    List<VodRecord> getAll(int size);

    @Query("select * from vodRecord where `sourceKey`=:sourceKey and `vodId`=:vodId")
    VodRecord getVodRecord(String sourceKey, String vodId);

    @Delete
    int delete(VodRecord record);

    @Query("select count(*) from vodRecord")
    int getCount();

    @Query("DELETE FROM vodRecord")
    void deleteAll();

    @Query("SELECT * FROM vodRecord WHERE id = :id")
    VodRecord getVodRecordById(int id);

    static boolean equals(VodRecord record1, VodRecord record2) {
        if (record1 == record2) return true;
        if (record1 == null || record2 == null) return false;
        return record1.getId() == record2.getId();
    }

    static void update(VodRecordDao dao, VodRecord record) {
        VodRecord existingRecord = dao.getVodRecordById(record.getId());
        if (existingRecord != null) {
            dao.insert(record);
        }
    }
    /**
     * 保留最新指定条数, 其他删除.
     * @param size 保留条数
     * @return
     */
    @Query("DELETE FROM vodRecord where id NOT IN (SELECT id FROM vodRecord ORDER BY updateTime desc LIMIT :size)")
    int reserver(int size);

}