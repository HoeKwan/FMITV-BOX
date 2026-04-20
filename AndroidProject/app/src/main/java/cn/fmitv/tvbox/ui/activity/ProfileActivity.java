package cn.fmitv.tvbox.ui.activity;


import android.annotation.SuppressLint;
import android.content.Intent;
import android.content.res.Configuration;
import android.os.Bundle;
import android.view.View;
import android.widget.Button;
import android.widget.LinearLayout;
import android.widget.TextView;

import androidx.fragment.app.Fragment;
import androidx.viewpager.widget.ViewPager;

import com.google.gson.Gson;
import com.google.gson.JsonObject;
import com.orhanobut.hawk.Hawk;

import java.util.ArrayList;
import java.util.List;
import java.util.UUID;

import cn.fmitv.tvbox.R;
import cn.fmitv.tvbox.base.App;
import cn.fmitv.tvbox.base.BaseActivity;
import cn.fmitv.tvbox.base.BaseLazyFragment;
import cn.fmitv.tvbox.data.AppDataManager;
import cn.fmitv.tvbox.ui.adapter.ProfilePageAdapter;
import cn.fmitv.tvbox.ui.dialog.ConfirmDialog;
import cn.fmitv.tvbox.ui.fragment.CollectFragment;
import cn.fmitv.tvbox.ui.fragment.HistoryFragment;
import cn.fmitv.tvbox.ui.fragment.ProfileFragment;
import cn.fmitv.tvbox.ui.fragment.SettingsFragment;
import cn.fmitv.tvbox.util.DefaultConfig;
import cn.fmitv.tvbox.util.HawkConfig;
import cn.fmitv.tvbox.util.LOG;

/**
 * @author pj567
 * @date :2021/1/7
 * @description:
 */
public class ProfileActivity extends BaseActivity {
    private Button profileBtn;
    private Button collectBtn;
    private Button historyBtn;
    private Button SettingsBtn;
    private ViewPager mViewPager;
    private int initFragment = 0;
    private List<BaseLazyFragment> fragments = new ArrayList<>();

    @Override
    protected int getLayoutResID() {
        return R.layout.activity_profile;
    }

    @Override
    protected void init() {
        Intent intent = getIntent();
        if (intent != null && intent.getExtras() != null) {
            Bundle bundle = intent.getExtras();
            initFragment = bundle.getInt("initFragment", 0);
        }
        initView();
        initViewPager();
        AppDataManager.initUserRecord();
    }

    @SuppressLint("SetTextI18n")
    private void initView() {
        profileBtn = findViewById(R.id.profileBtn);
        collectBtn = findViewById(R.id.collectBtn);
        historyBtn = findViewById(R.id.historyBtn);
        SettingsBtn = findViewById(R.id.SettingsBtn);

        mViewPager = findViewById(R.id.mViewPager);

        if(supportsTouch()) {
            switch (initFragment) {
                case 1:
                    collectBtn.requestFocus();
                    break;
                case 2:
                    historyBtn.requestFocus();
                    break;
                case 3:
                    SettingsBtn.requestFocus();
                    break;
                default:
                    profileBtn.requestFocus();
                    break;
            }
            profileBtn.setOnFocusChangeListener(new View.OnFocusChangeListener() {
                @Override
                public void onFocusChange(View v, boolean hasFocus) {
                    if (hasFocus) {
                        mViewPager.setCurrentItem(0);
                    }
                }
            });
            collectBtn.setOnFocusChangeListener(new View.OnFocusChangeListener() {
                @Override
                public void onFocusChange(View v, boolean hasFocus) {
                    if (hasFocus) {
                        mViewPager.setCurrentItem(1);
                    }
                }
            });
            historyBtn.setOnFocusChangeListener(new View.OnFocusChangeListener() {
                @Override
                public void onFocusChange(View v, boolean hasFocus) {
                    if (hasFocus) {
                        mViewPager.setCurrentItem(2);
                    }
                }
            });
            SettingsBtn.setOnFocusChangeListener(new View.OnFocusChangeListener() {
                @Override
                public void onFocusChange(View v, boolean hasFocus) {
                    if (hasFocus) {
                        mViewPager.setCurrentItem(3);
                    }
                }
            });
        } else {
            profileBtn.setOnClickListener(new View.OnClickListener() {
                @Override
                public void onClick(View v) {
                    mViewPager.setCurrentItem(0);
                }
            });
            collectBtn.setOnClickListener(new View.OnClickListener() {
                @Override
                public void onClick(View v) {
                    mViewPager.setCurrentItem(1);
                }
            });
            historyBtn.setOnClickListener(new View.OnClickListener() {
                @Override
                public void onClick(View v) {
                    mViewPager.setCurrentItem(2);
                }
            });
            SettingsBtn.setOnClickListener(new View.OnClickListener() {
                @Override
                public void onClick(View v) {
                    mViewPager.setCurrentItem(3);
                }
            });
        }
    }

    @SuppressLint("ChromeOsOnConfigurationChanged")
    @Override
    public void onConfigurationChanged(Configuration newConfig) {
        super.onConfigurationChanged(newConfig);

        // 计算当前屏幕的宽高比
        float currentAspectRatio = App.getaspectRatio(this);
        // 判断屏幕比例是否发生改变
        if (App.aspectRatio != -1 && App.aspectRatio != currentAspectRatio) {
            App.aspectRatio = currentAspectRatio;
            int currentFragment = mViewPager.getCurrentItem();
            Intent intent = new Intent(this, ProfileActivity.class);
            intent.setFlags(Intent.FLAG_ACTIVITY_CLEAR_TASK);
            Bundle bundle = new Bundle();
            bundle.putInt("initFragment", currentFragment);
            intent.putExtras(bundle);
            this.startActivity(intent);
            finish();
        }

    }
    private void initViewPager() {
        fragments.add(ProfileFragment.newInstance());
        fragments.add(CollectFragment.newInstance());
        fragments.add(HistoryFragment.newInstance());
        fragments.add(SettingsFragment.newInstance());
        ProfilePageAdapter pageAdapter = new ProfilePageAdapter(getSupportFragmentManager(), fragments);
        mViewPager.setAdapter(pageAdapter);
        mViewPager.setCurrentItem(initFragment);
    }

    @Override
    public void onPause() {
        super.onPause();
        if (CollectFragment.collectDelMode) {
            CollectFragment.togglecollectDelMode();
        }
        if (HistoryFragment.historyDelMode) {
            HistoryFragment.togglehistoryDelMode();
        }
    }

    @Override
    public void onBackPressed() {
        if (CollectFragment.collectDelMode) {
            CollectFragment.togglecollectDelMode();
            return;
        }
        if (HistoryFragment.historyDelMode) {
            HistoryFragment.togglehistoryDelMode();
            return;
        }
        super.onBackPressed();
    }
}
