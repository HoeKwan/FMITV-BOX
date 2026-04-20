INSERT INTO `article` VALUES
  (1,'2024年2月2日-公告','<p style=\"text-align: center;\"><span style=\"font-size: 36px; font-family: 楷体, 楷体_GB2312, SimKai; text-decoration: line-through;\">公告测试</span></p>',1,'2024-02-02 20:50:43','2024-02-03 03:21:28'),
  (2,'版本1.0更新日志','<p>* 优化界面</p><p>* 优化代码</p>',2,'2024-02-02 21:07:05','2024-02-02 21:07:05');

INSERT INTO `config` VALUES
  ('crash_warning_email',NULL),
  ('default_days','1'),
  ('is_clear_log','0'),
  ('is_forbid_china','0'),
  ('is_forbid_oversea','0'),
  ('is_forbid_robot','1'),
  ('is_invite_register','1'),
  ('is_register','1'),
  ('is_reset_password','0'),
  ('live_epg_url','http://tv.fmitv.cn/epg?channel={name}&date={date}'),
  ('live_logo_url','http://tv.fmitv.cn/logo/{name}.png'),
  ('live_ua','TVLive'),
  ('register_ip_limit','2'),
  ('reset_password_times','1'),
  ('spider','http://tv.fmitv.cn/assets/client/csp.jar'),
  ('wallpaper_url','https://tuapi.eees.cc/api.php?category=fengjing&type=302'),
  ('website_name','肥米影视'),
  ('website_security_code',''),
  ('website_url','http://tv.fmitv.cn');

INSERT INTO `parses` VALUES
  (1,'虾米',1,0,0,'https://jx.xmflv.com/?url=','[\"qq\",\"腾讯\",\"qiyi\",\"爱奇艺\",\"奇艺\",\"youku\",\"优酷\",\"mgtv\",\"芒果\",\"letv\",\"乐视\",\"pptv\",\"PPTV\",\"sohu\",\"bilibili\",\"哔哩哔哩\",\"哔哩\"]',NULL),
  (2,'小鱼',1,1,0,'http://json.84jia.com/home/api?type=ys&uid=335253&key=demprsyzBMQRVY0234&url=','[\"qq\",\"腾讯\",\"qiyi\",\"爱奇艺\",\"奇艺\",\"youku\",\"优酷\",\"tucheng\",\"sohu\",\"搜狐\",\"letv\",\"乐视\",\"mgtv\",\"芒果\",\"tnmb\",\"seven\",\"yzm\",\"aliyun\",\"RJuMao\",\"bilibili\",\"1905\",\"xinvip\",\"XAL\",\"qiqi\",\"XALS\",\"YuMi-vip\"]','Lavf/58.12.100'),
  (3,'夜幕解析',1,0,0,'https://www.yemu.xyz/?url=','[\"qq\",\"腾讯\",\"qiyi\",\"爱奇艺\",\"奇艺\",\"youku\",\"优酷\",\"sohu\",\"搜狐\",\"letv\",\"乐视\",\"imgo\",\"mgtv\",\"芒果\",\"rx\",\"ltnb\",\"bilibili\",\"1905\",\"xigua\"]','okhttp/4.1.0'),
  (4,'JsonPlayer',1,0,0,'https://jx.jsonplayer.com/player/?url=','[\"qq\",\"腾讯\",\"qiyi\",\"爱奇艺\",\"奇艺\",\"youku\",\"优酷\",\"mgtv\",\"芒果\",\"letv\",\"乐视\",\"pptv\",\"PPTV\",\"sohu\",\"bilibili\",\"哔哩哔哩\",\"哔哩\"]','okhttp/4.1.0');

INSERT INTO `sites` VALUES
  (1,'csp_DouDou','豆瓣评分',1,3,0,'csp_DouDou',0,0,1,0,NULL,NULL,NULL,NULL),
  (2,'csp_Lib','LibVio',1,3,1,'csp_Libvio',1,1,1,0,'https://www.libvio.pw/',NULL,NULL,NULL),
  (3,'csp_Anime1','日本动漫',1,3,1,'csp_Anime1',1,1,1,0,NULL,NULL,NULL,NULL),
  (4,'csp_Dm84','动漫巴士',1,3,1,'csp_Dm84',1,1,1,0,NULL,NULL,NULL,NULL),
  (5,'csp_Ysj','异世界',1,3,1,'csp_Ysj',1,1,1,0,NULL,NULL,NULL,NULL),
  (6,'push_agent','推送',1,3,2,'csp_Push',0,0,0,0,'http://127.0.0.1:9978/file/tvfan/token.txt+4k|auto|fhd',NULL,NULL,NULL),
  (7,'量子','量子影视',1,1,1,'https://cj.lziapi.com/api.php/provide/vod',1,0,0,1,NULL,NULL,NULL,'[\"国产剧\",\"国产动漫\",\"泰国剧\",\"台湾剧\",\"香港剧\",\"欧美剧\",\"韩国剧\",\"日本剧\",\"动漫\",\"体育\",\"剧情片\",\"动作片\",\"爱情片\",\"喜剧片\"]'),
  (8,'索尼','索尼影视',1,1,1,'https://suoniapi.com/api.php/provide/vod',1,0,0,1,NULL,NULL,NULL,NULL),
  (9,'暴风','暴风影视',1,1,1,'https://bfzyapi.com/api.php/provide/vod',1,0,0,1,NULL,NULL,NULL,'[\"动作片\",\"喜剧片\",\"科幻片\",\"恐怖片\",\"爱情片\",\"剧情片\",\"战争片\",\"纪录片\",\"国产剧\",\"欧美剧\",\"犯罪片\",\"香港剧\",\"韩国剧\",\"台湾剧\",\"日本剧\",\"海外剧\",\"其他片\",\"悬疑片\",\"奇幻片\",\"动画片\",\"国产动漫\",\"日韩动漫\",\"欧美动漫\",\"港台动漫\",\"海外动漫\",\"大陆综艺\",\"港台综艺\",\"日韩综艺\",\"欧美综艺\"]'),
  (10,'非凡','非凡影视',1,1,1,'http://cj.ffzyapi.com/api.php/provide/vod',1,0,0,1,NULL,NULL,NULL,'[\"动作片\",\"喜剧片\",\"科幻片\",\"恐怖片\",\"爱情片\",\"剧情片\",\"战争片\",\"记录片\",\"国产剧\",\"欧美剧\",\"香港剧\",\"韩国剧\",\"台湾剧\",\"日本剧\",\"海外剧\",\"泰国剧\",\"国产动漫\",\"日韩动漫\",\"欧美动漫\",\"港台动漫\",\"海外动漫\",\"大陆综艺\",\"港台综艺\",\"日韩综艺\",\"欧美综艺\"]'),
  (11,'drpy_js_iqiyi','爱奇艺',1,3,0,'http://tv.fmitv.cn/assets/client/drpy2.min.js',1,1,1,0,'http://tv.fmitv.cn/assets/client/iqiyi.js',NULL,NULL,NULL),
  (12,'drpy_js_txyun','腾讯视频',1,3,0,'http://tv.fmitv.cn/assets/client/drpy2.min.js',1,1,1,0,'http://tv.fmitv.cn/assets/client/txyun.js',NULL,NULL,NULL),
  (13,'drpy_js_mgtv','芒果TV',1,3,0,'http://tv.fmitv.cn/assets/client/drpy2.min.js',1,1,1,0,'http://tv.fmitv.cn/assets/client/mgtv.js',NULL,NULL,NULL),
  (14,'原创','原创影视',1,3,1,'csp_YCyz',1,1,0,1,NULL,NULL,NULL,NULL),
  (15,'苹果','苹果影视',1,3,1,'csp_LiteApple',1,1,0,1,NULL,NULL,NULL,NULL),
  (16,'文采','文采影视',1,3,1,'csp_Jpys',1,1,0,1,NULL,NULL,NULL,NULL),
  (17,'zxzj','在线追剧',1,3,1,'csp_Zxzj',1,1,0,1,'https://www.zxzjhd.com/',NULL,NULL,NULL),
  (18,'低端','低端影视',1,3,1,'csp_Ddrk',1,1,0,1,NULL,NULL,NULL,NULL),
  (19,'可可','可可影视',1,3,1,'csp_Kekys',1,1,0,1,NULL,NULL,NULL,NULL),
  (20,'热播','热播影视',1,3,1,'csp_AppTT',1,1,0,1,'AO7TcBkd8I/B5wQc4Qma+pU=',NULL,NULL,NULL),
  (21,'比特','比特影视',1,3,1,'csp_Bttwoo',1,1,0,1,NULL,NULL,NULL,NULL),
  (22,'厂长','厂长影视',1,3,1,'csp_NewCz',1,1,0,1,'https://www.czzyvideo.com/',NULL,NULL,NULL),
  (23,'糯米','糯米影视',1,3,1,'csp_Nmyswv',1,1,0,1,NULL,NULL,NULL,NULL),
  (24,'港迷','港迷影视',1,3,1,'csp_AppSK',1,0,0,0,'FbjPcVZY48PN/RIZ5UWFrphwLIZMAYVUEz5FpK6jnh0fUMKIpzPWz0jI/rymDTutcXiX2Dhu1XsjGntrH8QzPldJXdqa2h7TLjJF3DFX',NULL,NULL,NULL),
  (25,'木星','木星影视',1,3,1,'csp_AppSx',1,1,0,1,'FbjPcVZY48PN/RIZ5QqOrsplZNERApoHSmxZ77D7wAtcAsqZuXTQzUHW+quzHG+7cXaG3SBwzihuA2NlCJpscUJASIGSmRiXKW5NhipHle83SfO6IA==',NULL,NULL,NULL),
  (26,'萌米','萌米影视',1,3,1,'csp_AppTT',1,1,0,1,'AO7TcBkd8I2bux0Y8Qze6tVlMg==',NULL,NULL,NULL),
  (27,'欢视','欢视',1,3,1,'csp_AppTT',1,1,0,1,'AO7TcBkd8I/B+Qsa7gqa+pU=',NULL,NULL,NULL);

