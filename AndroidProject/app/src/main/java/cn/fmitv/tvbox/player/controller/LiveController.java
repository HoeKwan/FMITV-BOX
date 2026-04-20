package cn.fmitv.tvbox.player.controller;

import android.content.Context;
import android.view.MotionEvent;
import android.widget.ProgressBar;

import cn.fmitv.tvbox.R;

import org.jetbrains.annotations.NotNull;

/**
 * 直播控制器
 */

public class LiveController extends BaseController {
    protected ProgressBar mLoading;
    private int minFlingDistance = 100;             //最小识别距离
    private int minFlingVelocity = 10;              //最小识别速度

    public LiveController(@NotNull Context context) {
        super(context);
    }

    @Override
    protected int getLayoutId() {
        return R.layout.player_live_control_view;
    }

    @Override
    protected void initView() {
        super.initView();
    }

    public interface LiveControlListener {
        boolean singleTap(MotionEvent e);

        void longPress();

        void playStateChanged(int playState);

        void changeSource(int direction);
        void changeChannel(int direction);
    }

    private LiveController.LiveControlListener listener = null;

    public void setListener(LiveController.LiveControlListener listener) {
        this.listener = listener;
    }

    @Override
    public boolean onSingleTapConfirmed(MotionEvent e) {
        if (listener.singleTap(e))
            return true;
        return super.onSingleTapConfirmed(e);
    }

    @Override
    public void onLongPress(MotionEvent e) {
        listener.longPress();
        super.onLongPress(e);
    }

    @Override
    protected void onPlayStateChanged(int playState) {
        super.onPlayStateChanged(playState);
        listener.playStateChanged(playState);
    }

    @Override
    public boolean onFling(MotionEvent e1, MotionEvent e2, float velocityX, float velocityY) {
        int screenWidth = getResources().getDisplayMetrics().widthPixels; // 获取屏幕宽度
        int screenHeight = getResources().getDisplayMetrics().heightPixels; // 获取屏幕高度

        // 计算滑动距离阈值
        float fifthScreenWidth = screenWidth / 8.0f;
        float halfScreenHeight = screenHeight / 4.0f;

        if (e1.getX() - e2.getX() > fifthScreenWidth && Math.abs(velocityX) > minFlingVelocity) {
            listener.changeSource(-1); // 左滑
        } else if (e2.getX() - e1.getX() > fifthScreenWidth && Math.abs(velocityX) > minFlingVelocity) {
            listener.changeSource(1); // 右滑
        } else if (e1.getY() - e2.getY() > halfScreenHeight && Math.abs(velocityY) > minFlingVelocity) {
            listener.changeChannel(1); // 上滑
        } else if (e2.getY() - e1.getY() > halfScreenHeight && Math.abs(velocityY) > minFlingVelocity) {
            listener.changeChannel(-1); // 下滑
        }
        return false;
    }


}
