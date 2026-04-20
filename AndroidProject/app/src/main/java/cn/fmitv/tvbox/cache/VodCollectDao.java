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
public interface VodCollectDao {
    @Insert(onConflict = OnConflictStrategy.REPLACE)
    long insert(VodCollect record);

    @Query("select * from vodCollect  order by updateTime desc")
    List<VodCollect> getAll();

    @Query("select * from vodCollect where `id`=:id")
    VodCollect getVodCollect(int id);

    @Query("delete from vodCollect where `id`=:id")
    void delete(int id);

    @Query("select * from vodCollect where `sourceKey`=:sourceKey and `vodId`=:vodId")
    VodCollect getVodCollect(String sourceKey, String vodId);

    @Query("SELECT * FROM vodCollect WHERE id = :id")
    VodCollect getVodCollectById(int id);

    default boolean equals(VodCollect collect1, VodCollect collect2) {
        if (collect1 == collect2) return true;
        if (collect1 == null || collect2 == null) return false;
        return collect1.getId() == collect2.getId();
    }

    default void update(VodCollectDao dao, VodCollect collect) {
        VodCollect existingCollect = dao.getVodCollectById(collect.getId());
        if (existingCollect != null) {
            dao.insert(collect);
        }
    }

    @Delete
    int delete(VodCollect record);

    @Query("DELETE FROM vodCollect")
    void deleteAll();
}