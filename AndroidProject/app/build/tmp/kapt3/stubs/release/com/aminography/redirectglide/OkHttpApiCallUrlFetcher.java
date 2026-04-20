package com.aminography.redirectglide;

/**
 * Fetches an [GlideUrl] using the okhttp library.
 */
@kotlin.Metadata(mv = {1, 9, 0}, k = 1, xi = 48, d1 = {"\u0000(\n\u0002\u0018\u0002\n\u0002\u0018\u0002\n\u0002\u0018\u0002\n\u0000\n\u0002\u0018\u0002\n\u0000\n\u0002\u0018\u0002\n\u0002\b\u0002\n\u0002\u0010\u0002\n\u0000\n\u0002\u0018\u0002\n\u0000\u0018\u00002\u00020\u00012\u00020\u0002B\u0015\u0012\u0006\u0010\u0003\u001a\u00020\u0004\u0012\u0006\u0010\u0005\u001a\u00020\u0006\u00a2\u0006\u0002\u0010\u0007J\u0010\u0010\b\u001a\u00020\t2\u0006\u0010\n\u001a\u00020\u000bH\u0016\u00a8\u0006\f"}, d2 = {"Lcom/aminography/redirectglide/OkHttpApiCallUrlFetcher;", "Lcom/aminography/redirectglide/OkHttpRedirectUrlFetcher;", "Lokhttp3/Callback;", "client", "Lokhttp3/Call$Factory;", "url", "Lcom/aminography/redirectglide/BaseApiCallGlideUrl;", "(Lokhttp3/Call$Factory;Lcom/aminography/redirectglide/BaseApiCallGlideUrl;)V", "consumeResponse", "", "response", "Lokhttp3/Response;", "app_release"})
public final class OkHttpApiCallUrlFetcher extends com.aminography.redirectglide.OkHttpRedirectUrlFetcher implements okhttp3.Callback {
    
    public OkHttpApiCallUrlFetcher(@org.jetbrains.annotations.NotNull()
    okhttp3.Call.Factory client, @org.jetbrains.annotations.NotNull()
    com.aminography.redirectglide.BaseApiCallGlideUrl url) {
        super(null, null);
    }
    
    @java.lang.Override()
    public void consumeResponse(@org.jetbrains.annotations.NotNull()
    okhttp3.Response response) {
    }
}