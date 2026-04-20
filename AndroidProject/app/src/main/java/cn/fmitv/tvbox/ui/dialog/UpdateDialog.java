package cn.fmitv.tvbox.ui.dialog;

import android.content.Context;
import android.content.DialogInterface;
import android.os.Build;
import android.text.Html;
import android.text.Spanned;
import android.view.View;
import android.widget.TextView;
import cn.fmitv.tvbox.R;
import cn.fmitv.tvbox.ui.activity.HomeActivity;

import androidx.core.text.HtmlCompat;

public class UpdateDialog extends BaseDialog {

    private Context context;
    private String apkUrl;
    private String updateDesc;

    public UpdateDialog(HomeActivity context, String updateDesc, String apkUrl) {
        super(context);
        this.context = context;
        this.updateDesc = updateDesc;
        this.apkUrl = apkUrl;
        setContentView(R.layout.dialog_update);
        setCanceledOnTouchOutside(false);
        TextView desc = findViewById(R.id.desc);
        TextView leftBtn = findViewById(R.id.leftBtn);
        TextView rightBtn = findViewById(R.id.rightBtn);
        // 将HTML文本转换为Spanned对象
        Spanned htmlSpanned = HtmlCompat.fromHtml(updateDesc, HtmlCompat.FROM_HTML_MODE_COMPACT);
        // 设置到TextView中
        desc.setText(htmlSpanned);

        leftBtn.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                try {
                    // 关闭 UpdateDialog 窗口
                    dismiss();
                    // 下载apk
                    context.updateApp(apkUrl);
                } catch (Exception e) {
                    e.printStackTrace();
                }
            }
        });
        rightBtn.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                dismiss();
            }
        });
        setOnCancelListener(new OnCancelListener() {
            @Override
            public void onCancel(DialogInterface dialog) {
                dismiss();
            }
        });
    }
    public static Spanned fromHtml(String html) {
        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.N) {
            return HtmlCompat.fromHtml(html, HtmlCompat.FROM_HTML_MODE_COMPACT);
        } else {
            // For devices below Android N
            return Html.fromHtml(html);
        }
    }

    public interface OnListener {
        void left();

        void right();

        void cancel();
    }

}
