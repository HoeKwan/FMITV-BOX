package cn.fmitv.tvbox.ui.dialog;

import android.content.Context;
import android.view.View;
import android.widget.TextView;

import androidx.annotation.NonNull;

import org.jetbrains.annotations.NotNull;

import cn.fmitv.tvbox.R;

public class ConfirmDialog extends BaseDialog {
    private final TextView tvInfo;
    private final TextView tvYes;
    private final TextView tvNo;
    private Runnable onConfirmCallback;
    private Runnable onCancelCallback;

    public ConfirmDialog(@NonNull @NotNull Context context, String confirmation) {
        super(context);
        setContentView(R.layout.dialog_confirm);
        setCanceledOnTouchOutside(true);
        tvInfo = findViewById(R.id.confirmation);
        tvYes = findViewById(R.id.btnConfirm);
        tvNo = findViewById(R.id.btnCancel);
        tvInfo.setText(confirmation);

        tvYes.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                if (onConfirmCallback != null) {
                    onConfirmCallback.run();
                }
                ConfirmDialog.this.dismiss();
            }
        });
        tvNo.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                if (onCancelCallback != null) {
                    onCancelCallback.run();
                }
                ConfirmDialog.this.dismiss();
            }
        });
    }

    public void setOnConfirmCallback(Runnable callback) {
        this.onConfirmCallback = callback;
    }

    public void setOnCancelCallback(Runnable callback) {
        this.onCancelCallback = callback;
    }
}

