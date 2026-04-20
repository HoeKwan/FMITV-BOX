package com.aminography.redirectglide;

/**
 * Fetches a direct url to the initial [GlideUrl] using the okhttp library.
 */
@kotlin.Metadata(mv = {1, 9, 0}, k = 1, xi = 48, d1 = {"\u0000L\n\u0002\u0018\u0002\n\u0002\u0018\u0002\n\u0000\n\u0002\u0018\u0002\n\u0000\n\u0002\u0018\u0002\n\u0002\b\u0002\n\u0002\u0018\u0002\n\u0000\n\u0002\u0018\u0002\n\u0002\b\u0005\n\u0002\u0010\b\n\u0000\n\u0002\u0018\u0002\n\u0002\b\t\n\u0002\u0010\u0002\n\u0002\b\u0003\n\u0002\u0018\u0002\n\u0002\b\u0003\n\u0002\u0018\u0002\n\u0002\b\u0003\b\u0016\u0018\u0000 &2\u00020\u0001:\u0001&B\u0015\u0012\u0006\u0010\u0002\u001a\u00020\u0003\u0012\u0006\u0010\u0004\u001a\u00020\u0005\u00a2\u0006\u0002\u0010\u0006J\u0006\u0010\u001b\u001a\u00020\u001cJ\u0006\u0010\u001d\u001a\u00020\u001cJ\u0010\u0010\u001e\u001a\u00020\u001c2\u0006\u0010\u001f\u001a\u00020 H\u0016J\u0016\u0010!\u001a\u00020\u001c2\u000e\u0010\t\u001a\n\u0012\u0006\b\u0000\u0012\u00020\u00050\nJ\u0018\u0010\"\u001a\u00020\u001c2\u0006\u0010\u0007\u001a\u00020\b2\u0006\u0010#\u001a\u00020$H\u0016J\u0018\u0010%\u001a\u00020\u001c2\u0006\u0010\u0007\u001a\u00020\b2\u0006\u0010\u001f\u001a\u00020 H\u0016R\u0010\u0010\u0007\u001a\u0004\u0018\u00010\bX\u0082\u000e\u00a2\u0006\u0002\n\u0000R$\u0010\t\u001a\f\u0012\u0006\b\u0000\u0012\u00020\u0005\u0018\u00010\nX\u0084\u000e\u00a2\u0006\u000e\n\u0000\u001a\u0004\b\u000b\u0010\f\"\u0004\b\r\u0010\u000eR\u000e\u0010\u0002\u001a\u00020\u0003X\u0082\u0004\u00a2\u0006\u0002\n\u0000R\u000e\u0010\u000f\u001a\u00020\u0010X\u0082\u000e\u00a2\u0006\u0002\n\u0000R\u001c\u0010\u0011\u001a\u0004\u0018\u00010\u0012X\u0084\u000e\u00a2\u0006\u000e\n\u0000\u001a\u0004\b\u0013\u0010\u0014\"\u0004\b\u0015\u0010\u0016R\u001a\u0010\u0004\u001a\u00020\u0005X\u0084\u000e\u00a2\u0006\u000e\n\u0000\u001a\u0004\b\u0017\u0010\u0018\"\u0004\b\u0019\u0010\u001a\u00a8\u0006\'"}, d2 = {"Lcom/aminography/redirectglide/OkHttpRedirectUrlFetcher;", "Lokhttp3/Callback;", "client", "Lokhttp3/Call$Factory;", "url", "Lcom/bumptech/glide/load/model/GlideUrl;", "(Lokhttp3/Call$Factory;Lcom/bumptech/glide/load/model/GlideUrl;)V", "call", "Lokhttp3/Call;", "callback", "Lcom/bumptech/glide/load/data/DataFetcher$DataCallback;", "getCallback", "()Lcom/bumptech/glide/load/data/DataFetcher$DataCallback;", "setCallback", "(Lcom/bumptech/glide/load/data/DataFetcher$DataCallback;)V", "redirectCount", "", "responseBody", "Lokhttp3/ResponseBody;", "getResponseBody", "()Lokhttp3/ResponseBody;", "setResponseBody", "(Lokhttp3/ResponseBody;)V", "getUrl", "()Lcom/bumptech/glide/load/model/GlideUrl;", "setUrl", "(Lcom/bumptech/glide/load/model/GlideUrl;)V", "cancel", "", "cleanup", "consumeResponse", "response", "Lokhttp3/Response;", "loadData", "onFailure", "e", "Ljava/io/IOException;", "onResponse", "Companion", "app_release"})
public class OkHttpRedirectUrlFetcher implements okhttp3.Callback {
    @org.jetbrains.annotations.NotNull()
    private final okhttp3.Call.Factory client = null;
    @org.jetbrains.annotations.NotNull()
    private com.bumptech.glide.load.model.GlideUrl url;
    @org.jetbrains.annotations.Nullable()
    private okhttp3.ResponseBody responseBody;
    @org.jetbrains.annotations.Nullable()
    private com.bumptech.glide.load.data.DataFetcher.DataCallback<? super com.bumptech.glide.load.model.GlideUrl> callback;
    @kotlin.jvm.Volatile()
    @org.jetbrains.annotations.Nullable()
    private volatile okhttp3.Call call;
    private int redirectCount = 5;
    @org.jetbrains.annotations.NotNull()
    private static final java.lang.String TAG = "OkHttpRedirectUrl";
    @org.jetbrains.annotations.NotNull()
    private static final java.lang.String LOCATION = "Location";
    public static final int DEFAULT_MAX_REDIRECT = 5;
    @org.jetbrains.annotations.NotNull()
    public static final com.aminography.redirectglide.OkHttpRedirectUrlFetcher.Companion Companion = null;
    
    public OkHttpRedirectUrlFetcher(@org.jetbrains.annotations.NotNull()
    okhttp3.Call.Factory client, @org.jetbrains.annotations.NotNull()
    com.bumptech.glide.load.model.GlideUrl url) {
        super();
    }
    
    @org.jetbrains.annotations.NotNull()
    protected final com.bumptech.glide.load.model.GlideUrl getUrl() {
        return null;
    }
    
    protected final void setUrl(@org.jetbrains.annotations.NotNull()
    com.bumptech.glide.load.model.GlideUrl p0) {
    }
    
    @org.jetbrains.annotations.Nullable()
    protected final okhttp3.ResponseBody getResponseBody() {
        return null;
    }
    
    protected final void setResponseBody(@org.jetbrains.annotations.Nullable()
    okhttp3.ResponseBody p0) {
    }
    
    @org.jetbrains.annotations.Nullable()
    protected final com.bumptech.glide.load.data.DataFetcher.DataCallback<? super com.bumptech.glide.load.model.GlideUrl> getCallback() {
        return null;
    }
    
    protected final void setCallback(@org.jetbrains.annotations.Nullable()
    com.bumptech.glide.load.data.DataFetcher.DataCallback<? super com.bumptech.glide.load.model.GlideUrl> p0) {
    }
    
    public final void loadData(@org.jetbrains.annotations.NotNull()
    com.bumptech.glide.load.data.DataFetcher.DataCallback<? super com.bumptech.glide.load.model.GlideUrl> callback) {
    }
    
    @java.lang.Override()
    public void onFailure(@org.jetbrains.annotations.NotNull()
    okhttp3.Call call, @org.jetbrains.annotations.NotNull()
    java.io.IOException e) {
    }
    
    @java.lang.Override()
    public void onResponse(@org.jetbrains.annotations.NotNull()
    okhttp3.Call call, @org.jetbrains.annotations.NotNull()
    okhttp3.Response response) {
    }
    
    public void consumeResponse(@org.jetbrains.annotations.NotNull()
    okhttp3.Response response) {
    }
    
    public final void cleanup() {
    }
    
    public final void cancel() {
    }
    
    @kotlin.Metadata(mv = {1, 9, 0}, k = 1, xi = 48, d1 = {"\u0000\u001a\n\u0002\u0018\u0002\n\u0002\u0010\u0000\n\u0002\b\u0002\n\u0002\u0010\b\n\u0000\n\u0002\u0010\u000e\n\u0002\b\u0002\b\u0086\u0003\u0018\u00002\u00020\u0001B\u0007\b\u0002\u00a2\u0006\u0002\u0010\u0002R\u000e\u0010\u0003\u001a\u00020\u0004X\u0086T\u00a2\u0006\u0002\n\u0000R\u000e\u0010\u0005\u001a\u00020\u0006X\u0082T\u00a2\u0006\u0002\n\u0000R\u000e\u0010\u0007\u001a\u00020\u0006X\u0082T\u00a2\u0006\u0002\n\u0000\u00a8\u0006\b"}, d2 = {"Lcom/aminography/redirectglide/OkHttpRedirectUrlFetcher$Companion;", "", "()V", "DEFAULT_MAX_REDIRECT", "", "LOCATION", "", "TAG", "app_release"})
    public static final class Companion {
        
        private Companion() {
            super();
        }
    }
}