package cn.fmitv.tvbox.util;

import cn.fmitv.tvbox.R;
import cn.fmitv.tvbox.api.ApiConfig;
import cn.fmitv.tvbox.bean.SourceBean;
import cn.fmitv.tvbox.ui.activity.HomeActivity;
import cn.fmitv.tvbox.ui.activity.SearchActivity;
import com.orhanobut.hawk.Hawk;

import java.util.ArrayList;
import java.util.Arrays;
import java.util.HashMap;
import java.util.List;

public class SearchHelper {

    public static HashMap<String, String> getSourcesForSearch() {
        String api = Hawk.get(HawkConfig.API_URL);
        if (api.isEmpty()) {
            return null;
        }
        HashMap < String, String > mCheckSources = new HashMap < > ();
        try {        	
            HashMap<String, HashMap<String, String>> mCheckSourcesForApi = Hawk.get(HawkConfig.SOURCES_FOR_SEARCH, new HashMap<>());
            mCheckSources = mCheckSourcesForApi.get(api);
        } catch (Exception ignored) {
            
        }
        if (mCheckSources == null || mCheckSources.size() <= 0) {
            if (mCheckSources == null) {
                mCheckSources = new HashMap < > ();
            }
            for (SourceBean bean: ApiConfig.get()
                .getSourceBeanList()) {
                if (!bean.isSearchable()) {
                    continue;
                }
                mCheckSources.put(bean.getKey(), "1");
            }
        }
        return mCheckSources;
    }

}