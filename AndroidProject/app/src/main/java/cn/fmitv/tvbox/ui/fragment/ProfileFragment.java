package cn.fmitv.tvbox.ui.fragment;

import android.content.Intent;
import android.os.Bundle;
import android.view.View;
import android.view.animation.BounceInterpolator;
import android.widget.Button;
import android.widget.ImageView;
import android.widget.TextView;

import com.chad.library.adapter.base.BaseQuickAdapter;
import com.google.gson.Gson;
import com.google.gson.JsonObject;
import com.orhanobut.hawk.Hawk;
import com.owen.tvrecyclerview.widget.TvRecyclerView;
import com.owen.tvrecyclerview.widget.V7GridLayoutManager;

import java.util.ArrayList;
import java.util.List;
import java.util.UUID;

import cn.fmitv.tvbox.R;
import cn.fmitv.tvbox.api.ApiConfig;
import cn.fmitv.tvbox.base.BaseLazyFragment;
import cn.fmitv.tvbox.cache.RoomDataManger;
import cn.fmitv.tvbox.cache.VodCollect;
import cn.fmitv.tvbox.data.AppDataManager;
import cn.fmitv.tvbox.ui.activity.DetailActivity;
import cn.fmitv.tvbox.ui.activity.ProfileActivity;
import cn.fmitv.tvbox.ui.activity.SearchActivity;
import cn.fmitv.tvbox.ui.adapter.CollectAdapter;
import cn.fmitv.tvbox.ui.dialog.ConfirmDialog;
import cn.fmitv.tvbox.util.DefaultConfig;
import cn.fmitv.tvbox.util.FastClickCheckUtil;
import cn.fmitv.tvbox.util.HawkConfig;

/**
 * @author pj567
 * @date :2021/3/9
 * @description:
 */
public class ProfileFragment extends BaseLazyFragment {

    private TextView userName;
    private TextView enableTime;
    private TextView expireTime;
    private TextView clientIp;
    private TextView clientArea;
    private Button btnLogout;

    public static ProfileFragment newInstance() {
        return new ProfileFragment().setArguments();
    }

    public ProfileFragment setArguments() {
        return this;
    }

    @Override
    protected int getLayoutResID() {
        return R.layout.fragment_profile;
    }

    @Override
    protected void init() {
        initView();
    }

    private void initView() {
        userName = findViewById(R.id.username);
        enableTime = findViewById(R.id.enable_time);
        expireTime = findViewById(R.id.expire_time);
        clientIp = findViewById(R.id.clientIp);
        clientArea = findViewById(R.id.clientArea);
        btnLogout = findViewById(R.id.btnLogout);

        String userInfo = Hawk.get(HawkConfig.USER_INFO);
        JsonObject dataObject = new Gson().fromJson(userInfo, JsonObject.class);
        String username = DefaultConfig.safeJsonString(dataObject, "username", "");
        String enable_time = DefaultConfig.safeJsonString(dataObject, "enable_time", "");
        String expire_time = DefaultConfig.safeJsonString(dataObject, "expire_time", "");
        String loginIp = DefaultConfig.safeJsonString(dataObject, "clientIp", "");
        String loginArea = DefaultConfig.safeJsonString(dataObject, "clientArea", "");

        userName.setText(getString(R.string.prf_account) + ": " + username);
        enableTime.setText(getString(R.string.prf_enbTime) + ": " + enable_time);
        expireTime.setText(getString(R.string.prf_expTime) + ": " +expire_time);
        clientIp.setText(getString(R.string.prf_clientIp) + ": " +loginIp);
        clientArea.setText(getString(R.string.prf_clientArea) + ": " +loginArea);

        btnLogout.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                String tvInfo = getString(R.string.prf_confirm);
                ConfirmDialog dialog = new ConfirmDialog(requireContext(), tvInfo);
                dialog.setOnConfirmCallback(new Runnable() {
                    @Override
                    public void run() {
                        String APP_ID = UUID.randomUUID().toString();
                        Hawk.put(HawkConfig.APP_UUID, APP_ID);
                        Intent intent = requireContext().getApplicationContext().getPackageManager().getLaunchIntentForPackage(requireActivity().getApplication().getPackageName());
                        intent.addFlags(Intent.FLAG_ACTIVITY_NEW_TASK | Intent.FLAG_ACTIVITY_CLEAR_TOP | Intent.FLAG_ACTIVITY_CLEAR_TASK);
                        requireContext().getApplicationContext().startActivity(intent);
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
    }

    @Override
    public void onDestroy() {
        super.onDestroy();
    }
}