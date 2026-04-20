package cn.fmitv.tvbox.ui.fragment;

import android.content.Intent;
import android.os.Bundle;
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
import cn.fmitv.tvbox.ui.activity.ProfileActivity;
import cn.fmitv.tvbox.ui.activity.SearchActivity;
import cn.fmitv.tvbox.ui.adapter.CollectAdapter;
import cn.fmitv.tvbox.ui.adapter.HistoryAdapter;
import cn.fmitv.tvbox.ui.dialog.ConfirmDialog;
import cn.fmitv.tvbox.util.FastClickCheckUtil;
import cn.fmitv.tvbox.util.HawkConfig;

/**
 * @author pj567
 * @date :2021/3/9
 * @description:
 */
public class HistoryFragment extends BaseLazyFragment {
    private static TextView tvDelTip;
    private ImageView tvDelete;
    private TextView tvTitle;
    private ImageView tvClear;
    private TvRecyclerView mGridView;
    public static HistoryAdapter historyAdapter;
    public static boolean historyDelMode = false;

    public static HistoryFragment newInstance() {
        return new HistoryFragment().setArguments();
    }

    public HistoryFragment setArguments() {
        return this;
    }

    @Override
    protected int getLayoutResID() {
        return R.layout.fragment_history;
    }

    @Override
    protected void init() {
        initView();
        initData();
    }

    public static void togglehistoryDelMode() {
        // takagen99: Toggle Delete Mode
        HawkConfig.historyDelete = !HawkConfig.historyDelete;
        historyAdapter.notifyDataSetChanged();

        historyDelMode = !historyDelMode;
        tvDelTip.setVisibility(historyDelMode ? View.VISIBLE : View.GONE);
    }

    private void initView() {
        tvDelTip = findViewById(R.id.tvDelTip);
        tvDelete = findViewById(R.id.tvDelete);
        tvTitle = findViewById(R.id.tvTitle);
        tvClear = findViewById(R.id.tvClear);
        mGridView = findViewById(R.id.mGridView);
        mGridView.setHasFixedSize(true);
        mGridView.setLayoutManager(new V7GridLayoutManager(this.mContext, isBaseOnWidth() ? 4 : 5));
        historyAdapter = new HistoryAdapter();
        tvTitle.setText(getString(R.string.act_hist));
        mGridView.setAdapter(historyAdapter);
        tvDelTip.setVisibility(historyDelMode ? View.VISIBLE : View.GONE);
        tvDelete.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                togglehistoryDelMode();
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
                        // if removing all History
                        List<VodInfo> vodInfoList = new ArrayList<>();
                        historyAdapter.setNewData(vodInfoList);
                        historyAdapter.notifyDataSetChanged();
                        RoomDataManger.deleteVodRecordAll();
                        AppDataManager.updateUserRecord("History");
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
        historyAdapter.setOnItemClickListener(new BaseQuickAdapter.OnItemClickListener() {
            @Override
            public void onItemClick(BaseQuickAdapter adapter, View view, int position) {
                FastClickCheckUtil.check(view);
                VodInfo vodInfo = historyAdapter.getData().get(position);

                if (vodInfo != null) {
                    if (historyDelMode) {
                        historyAdapter.remove(position);
                        RoomDataManger.deleteVodRecord(vodInfo.sourceKey, vodInfo);
                        AppDataManager.updateUserRecord("History");
                    } else {
                        Bundle bundle = new Bundle();
                        bundle.putString("id", vodInfo.id);
                        bundle.putString("sourceKey", vodInfo.sourceKey);
                        jumpActivity(DetailActivity.class, bundle);
                    }
                }

            }
        });
        historyAdapter.setOnItemLongClickListener(new BaseQuickAdapter.OnItemLongClickListener() {
            @Override
            public boolean onItemLongClick(BaseQuickAdapter adapter, View view, int position) {
                tvDelete.setFocusable(true);
                togglehistoryDelMode();
                return true;
            }
        });
    }

    private void initData() {
        List<VodInfo> allVodRecord = RoomDataManger.getAllVodRecord(100);
        List<VodInfo> vodInfoList = new ArrayList<>();
        for (VodInfo vodInfo : allVodRecord) {
            if (vodInfo.playNote != null && !vodInfo.playNote.isEmpty()) {
                vodInfo.note = "看到" + vodInfo.playNote;
            }
            vodInfoList.add(vodInfo);
        }
        historyAdapter.setNewData(vodInfoList);
    }

    @Override
    public void onDestroy() {
        super.onDestroy();
    }
}