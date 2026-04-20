package cn.fmitv.tvbox.ui.dialog;

import android.content.Context;
import android.view.View;
import android.widget.TextView;

import androidx.annotation.NonNull;

import cn.fmitv.tvbox.R;
import cn.fmitv.tvbox.util.FastClickCheckUtil;
import cn.fmitv.tvbox.util.HawkConfig;
import com.orhanobut.hawk.Hawk;

import org.jetbrains.annotations.NotNull;

/**
 * 描述
 *
 * @author pj567
 * @since 2020/12/27
 */
public class HomeIconDialog extends BaseDialog {
    private final TextView tvHomeSearch;
    private final TextView tvHomeProfile;

    public HomeIconDialog(@NonNull @NotNull Context context) {
        super(context);
        setContentView(R.layout.dialog_homeoption);
        setCanceledOnTouchOutside(true);
        tvHomeSearch = findViewById(R.id.tvHomeSearch);
        tvHomeSearch.setText(Hawk.get(HawkConfig.HOME_SEARCH_POSITION, false) ? context.getString(R.string.set_up) : context.getString(R.string.set_down));
        tvHomeProfile = findViewById(R.id.tvHomeProfile);
        tvHomeProfile.setText(Hawk.get(HawkConfig.HOME_PROFILE_POSITION, true) ? context.getString(R.string.set_up) : context.getString(R.string.set_down));

        findViewById(R.id.llSearch).setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                FastClickCheckUtil.check(v);
                Hawk.put(HawkConfig.HOME_SEARCH_POSITION, !Hawk.get(HawkConfig.HOME_SEARCH_POSITION, false));
                tvHomeSearch.setText(Hawk.get(HawkConfig.HOME_SEARCH_POSITION, false) ? context.getString(R.string.set_up) : context.getString(R.string.set_down));
            }
        });
        findViewById(R.id.llProfile).setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                FastClickCheckUtil.check(v);
                Hawk.put(HawkConfig.HOME_PROFILE_POSITION, !Hawk.get(HawkConfig.HOME_PROFILE_POSITION, true));
                tvHomeProfile.setText(Hawk.get(HawkConfig.HOME_PROFILE_POSITION, true) ? context.getString(R.string.set_up) : context.getString(R.string.set_down));
            }
        });
    }

}