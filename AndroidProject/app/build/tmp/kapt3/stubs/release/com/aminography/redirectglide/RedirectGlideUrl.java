package com.aminography.redirectglide;

/**
 * An extension of [GlideUrl] which holds maximum number of possible redirection.
 */
@kotlin.Metadata(mv = {1, 9, 0}, k = 1, xi = 48, d1 = {"\u0000&\n\u0002\u0018\u0002\n\u0002\u0018\u0002\n\u0000\n\u0002\u0018\u0002\n\u0000\n\u0002\u0010\b\n\u0000\n\u0002\u0010\u000e\n\u0002\b\u0002\n\u0002\u0018\u0002\n\u0002\b\u0006\b\u0016\u0018\u00002\u00020\u0001B\u0019\b\u0016\u0012\b\u0010\u0002\u001a\u0004\u0018\u00010\u0003\u0012\u0006\u0010\u0004\u001a\u00020\u0005\u00a2\u0006\u0002\u0010\u0006B\u0019\b\u0016\u0012\b\u0010\u0002\u001a\u0004\u0018\u00010\u0007\u0012\u0006\u0010\u0004\u001a\u00020\u0005\u00a2\u0006\u0002\u0010\bB#\b\u0016\u0012\b\u0010\u0002\u001a\u0004\u0018\u00010\u0003\u0012\b\u0010\t\u001a\u0004\u0018\u00010\n\u0012\u0006\u0010\u0004\u001a\u00020\u0005\u00a2\u0006\u0002\u0010\u000bB#\b\u0016\u0012\b\u0010\u0002\u001a\u0004\u0018\u00010\u0007\u0012\b\u0010\t\u001a\u0004\u0018\u00010\n\u0012\u0006\u0010\u0004\u001a\u00020\u0005\u00a2\u0006\u0002\u0010\fR\u001e\u0010\u0004\u001a\u00020\u00052\u0006\u0010\r\u001a\u00020\u0005@BX\u0086\u000e\u00a2\u0006\b\n\u0000\u001a\u0004\b\u000e\u0010\u000f\u00a8\u0006\u0010"}, d2 = {"Lcom/aminography/redirectglide/RedirectGlideUrl;", "Lcom/bumptech/glide/load/model/GlideUrl;", "url", "Ljava/net/URL;", "maxRedirectCount", "", "(Ljava/net/URL;I)V", "", "(Ljava/lang/String;I)V", "headers", "Lcom/bumptech/glide/load/model/Headers;", "(Ljava/net/URL;Lcom/bumptech/glide/load/model/Headers;I)V", "(Ljava/lang/String;Lcom/bumptech/glide/load/model/Headers;I)V", "<set-?>", "getMaxRedirectCount", "()I", "app_release"})
public class RedirectGlideUrl extends com.bumptech.glide.load.model.GlideUrl {
    private int maxRedirectCount;
    
    public final int getMaxRedirectCount() {
        return 0;
    }
    
    public RedirectGlideUrl(@org.jetbrains.annotations.Nullable()
    java.net.URL url, int maxRedirectCount) {
        super(null);
    }
    
    public RedirectGlideUrl(@org.jetbrains.annotations.Nullable()
    java.lang.String url, int maxRedirectCount) {
        super(null);
    }
    
    public RedirectGlideUrl(@org.jetbrains.annotations.Nullable()
    java.net.URL url, @org.jetbrains.annotations.Nullable()
    com.bumptech.glide.load.model.Headers headers, int maxRedirectCount) {
        super(null);
    }
    
    public RedirectGlideUrl(@org.jetbrains.annotations.Nullable()
    java.lang.String url, @org.jetbrains.annotations.Nullable()
    com.bumptech.glide.load.model.Headers headers, int maxRedirectCount) {
        super(null);
    }
}