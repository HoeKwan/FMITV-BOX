package cn.fmitv.tvbox.ui.fragment;

import android.content.Intent;
import android.os.Bundle;
import android.util.Log;
import android.view.View;
import android.view.animation.BounceInterpolator;
import android.widget.ImageView;
import android.widget.TextView;

import com.chad.library.adapter.base.BaseQuickAdapter;
import com.owen.tvrecyclerview.widget.TvRecyclerView;
import com.owen.tvrecyclerview.widget.V7GridLayoutManager;

import org.greenrobot.eventbus.EventBus;
import org.greenrobot.eventbus.Subscribe;
import org.greenrobot.eventbus.ThreadMode;

import java.util.ArrayList;
import java.util.List;

import cn.fmitv.tvbox.R;
import cn.fmitv.tvbox.api.ApiConfig;
import cn.fmitv.tvbox.base.BaseLazyFragment;
import cn.fmitv.tvbox.bean.VodInfo;
import cn.fmitv.tvbox.cache.RoomDataManger;
import cn.fmitv.tvbox.cache.VodCollect;
import cn.fmitv.tvbox.data.AppDataManager;
import cn.fmitv.tvbox.event.RefreshEvent;
import cn.fmitv.tvbox.ui.activity.DetailActivity;
import cn.fmitv.tvbox.ui.activity.SearchActivity;
import cn.fmitv.tvbox.ui.activity.ProfileActivity;
import cn.fmitv.tvbox.ui.adapter.CollectAdapter;
import cn.fmitv.tvbox.ui.adapter.HistoryAdapter;
import cn.fmitv.tvbox.ui.dialog.ConfirmDialog;
import cn.fmitv.tvbox.util.FastClickCheckUtil;
import cn.fmitv.tvbox.util.HawkConfig;
import cn.fmitv.tvbox.util.LOG;

/**
 * @author pj567
 * @date :2021/3/9
 * @description:
 */
public class CollectFragment extends BaseLazyFragment {
    private static TextView tvDelTip;
    private ImageView tvDelete;
    private TextView tvTitle;
    private ImageView tvClear;
    private TvRecyclerView mGridView;
    public static CollectAdapter collectAdapter;
    public static boolean collectDelMode = false;

    public static CollectFragment newInstance() {
        return new CollectFragment().setArguments();
    }

    public CollectFragment setArguments() {
        return this;
    }

    @Override
    protected int getLayoutResID() {
        return R.layout.fragment_collect;
    }

    @Override
    protected void init() {
        initView();
        initData();
    }

    public static void togglecollectDelMode() {
        // takagen99: Toggle Delete Mode
        HawkConfig.collectDelete = !HawkConfig.collectDelete;
        collectAdapter.notifyDataSetChanged();

        collectDelMode = !collectDelMode;
        tvDelTip.setVisibility(collectDelMode ? View.VISIBLE : View.GONE);
    }

    private void initView() {
        tvDelTip = findViewById(R.id.tvDelTip);
        tvDelete = findViewById(R.id.tvDelete);
        tvTitle = findViewById(R.id.tvTitle);
        tvClear = findViewById(R.id.tvClear);
        mGridView = findViewById(R.id.mGridView);
        mGridView.setHasFixedSize(true);
        mGridView.setLayoutManager(new V7GridLayoutManager(this.mContext, isBaseOnWidth() ? 4 : 5));
        collectAdapter = new CollectAdapter();
        tvTitle.setText(getString(R.string.act_fav));
        mGridView.setAdapter(collectAdapter);
        tvDelTip.setVisibility(collectDelMode ? View.VISIBLE : View.GONE);
        tvDelete.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                togglecollectDelMode();
            }
        });
        tvClear.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                String tvInfo = getString(R.string.dia_confirm);
                ConfirmDialog dialog = new ConfirmDialog(requireContext(), tvInfo);
                dialog.setOnConfirmCallback(new Runnable() {
                    @Override
                    public void run() {
                        // if removing all Favorites
                        List<VodCollect> vodInfoList = new ArrayList<>();
                        collectAdapter.setNewData(vodInfoList);
                        collectAdapter.notifyDataSetChanged();
                        RoomDataManger.deleteVodCollectAll();
                        AppDataManager.updateUserRecord("Collect");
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
        });
        mGridView.setOnInBorderKeyEventListener(new TvRecyclerView.OnInBorderKeyEventListener() {
            @Override
            public boolean onInBorderKeyEvent(int direction, View focused) {
                if (direction == View.FOCUS_UP) {
                    tvDelete.setFocusable(true);
                    tvClear.setFocusable(true);
                    tvDelete.requestFocus();
                }
                return false;
            }
        });
        mGridView.setOnItemListener(new TvRecyclerView.OnItemListener() {
            @Override
            public void onItemPreSelected(TvRecyclerView parent, View itemView, int position) {
                itemView.animate().scaleX(1.0f).scaleY(1.0f).setDuration(300).setInterpolator(new BounceInterpolator()).start();
            }

            @Override
            public void onItemSelected(TvRecyclerView parent, View itemView, int position) {
                itemView.animate().scaleX(1.2f).scaleY(1.2f).setDuration(300).setInterpolator(new BounceInterpolator()).start();
            }

            @Override
            public void onItemClick(TvRecyclerView parent, View itemView, int position) {

            }
        });
        collectAdapter.setOnItemClickListener(new BaseQuickAdapter.OnItemClickListener() {
            @Override
            public void onItemClick(BaseQuickAdapter adapter, View view, int position) {
                FastClickCheckUtil.check(view);
                VodCollect vodInfo = collectAdapter.getData().get(position);
                if (vodInfo != null) {
                    if (collectDelMode) {
                        collectAdapter.remove(position);
                        RoomDataManger.deleteVodCollect(vodInfo.getId());
                        AppDataManager.updateUserRecord("Collect");
                    } else {
                        if (ApiConfig.get().getSource(vodInfo.sourceKey) != null) {
                            Bundle bundle = new Bundle();
                            bundle.putString("id", vodInfo.vodId);
                            bundle.putString("sourceKey", vodInfo.sourceKey);
                            jumpActivity(DetailActivity.class, bundle);
                        } else {
                            Intent newIntent = new Intent(mContext, SearchActivity.class);
                            newIntent.putExtra("title", vodInfo.name);
                            newIntent.setFlags(Intent.FLAG_ACTIVITY_NEW_TASK | Intent.FLAG_ACTIVITY_CLEAR_TOP);
                            startActivity(newIntent);
                        }
                    }
                }
            }
        });
        collectAdapter.setOnItemLongClickListener(new BaseQuickAdapter.OnItemLongClickListener() {
            @Override
            public boolean onItemLongClick(BaseQuickAdapter adapter, View view, int position) {
                tvDelete.setFocusable(true);
                togglecollectDelMode();
                return true;
            }
        });
    }

    private void initData() {
        List<VodCollect> allVodRecord = RoomDataManger.getAllVodCollect();
        List<VodCollect> vodInfoList = new ArrayList<>();
        for (VodCollect vodInfo : allVodRecord) {
            vodInfoList.add(vodInfo);
        }
        collectAdapter.setNewData(vodInfoList);
    }

    @Override
    public void onDestroy() {
        super.onDestroy();
    }
}