package com.aminography.redirectglide;

/**
 * An extension of [GlideUrl] which parses the Api result to extract the image url.
 */
@kotlin.Metadata(mv = {1, 9, 0}, k = 1, xi = 48, d1 = {"\u0000 \n\u0002\u0018\u0002\n\u0002\u0018\u0002\n\u0000\n\u0002\u0018\u0002\n\u0000\n\u0002\u0010\u000e\n\u0002\b\u0002\n\u0002\u0018\u0002\n\u0002\b\u0005\b&\u0018\u00002\u00020\u0001B\u0011\b\u0016\u0012\b\u0010\u0002\u001a\u0004\u0018\u00010\u0003\u00a2\u0006\u0002\u0010\u0004B\u0011\b\u0016\u0012\b\u0010\u0002\u001a\u0004\u0018\u00010\u0005\u00a2\u0006\u0002\u0010\u0006B\u001b\b\u0016\u0012\b\u0010\u0002\u001a\u0004\u0018\u00010\u0003\u0012\b\u0010\u0007\u001a\u0004\u0018\u00010\b\u00a2\u0006\u0002\u0010\tB\u001b\b\u0016\u0012\b\u0010\u0002\u001a\u0004\u0018\u00010\u0005\u0012\b\u0010\u0007\u001a\u0004\u0018\u00010\b\u00a2\u0006\u0002\u0010\nJ\u0014\u0010\u000b\u001a\u0004\u0018\u00010\u00052\b\u0010\f\u001a\u0004\u0018\u00010\u0005H&\u00a8\u0006\r"}, d2 = {"Lcom/aminography/redirectglide/BaseApiCallGlideUrl;", "Lcom/aminography/redirectglide/RedirectGlideUrl;", "url", "Ljava/net/URL;", "(Ljava/net/URL;)V", "", "(Ljava/lang/String;)V", "headers", "Lcom/bumptech/glide/load/model/Headers;", "(Ljava/net/URL;Lcom/bumptech/glide/load/model/Headers;)V", "(Ljava/lang/String;Lcom/bumptech/glide/load/model/Headers;)V", "extractImageUrl", "apiResult", "app_release"})
public abstract class BaseApiCallGlideUrl extends com.aminography.redirectglide.RedirectGlideUrl {
    
    public BaseApiCallGlideUrl(@org.jetbrains.annotations.Nullable()
    java.net.URL url) {
        super(null, 0);
    }
    
    public BaseApiCallGlideUrl(@org.jetbrains.annotations.Nullable()
    java.lang.String url) {
        super(null, 0);
    }
    
    public BaseApiCallGlideUrl(@org.jetbrains.annotations.Nullable()
    java.net.URL url, @org.jetbrains.annotations.Nullable()
    com.bumptech.glide.load.model.Headers headers) {
        super(null, 0);
    }
    
    public BaseApiCallGlideUrl(@org.jetbrains.annotations.Nullable()
    java.lang.String url, @org.jetbrains.annotations.Nullable()
    com.bumptech.glide.load.model.Headers headers) {
        super(null, 0);
    }
    
    /**
     * @param apiResult the string result of calling Api
     * @return extracted image url from the apiResult
     */
    @org.jetbrains.annotations.Nullable()
    public abstract java.lang.String extractImageUrl(@org.jetbrains.annotations.Nullable()
    java.lang.String apiResult);
}