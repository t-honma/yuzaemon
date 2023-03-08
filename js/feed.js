 $(document).ready(function(){
	 var rssURL ="http://rssblog.ameba.jp/matsuriyayuzaemon/rss20.xml";//フィードを取得するアドレスを記述
	 $.ajax({
		 url:'cdxml.php',//記述したphpのファイルまでのパス
		 type:'GET',
		 dataType:'xml',
		 data: {
		 url:rssURL
	 }
	 })
	 //データ読み込みできた場合の処理
	 .done(function(data){
		 $(data).find('channel item').each(function(i){
			 var itemTitle = $(this).find('title').text();//記事タイトルの取得
			 var permaLink = $(this).find('link').text();//記事リンクの取得
			 
			 var pubText = $(this).find('pubDate').text();//記事更新日の取得
			 var pubDate = new Date(pubText);
			 var dateString = pubDate.getFullYear() + '/' + (pubDate.getMonth() + 1) + '/' + pubDate.getDate() 
			 
			 $('#feed').append(
			 $('<li></li>').append(
			  $('<a></a>')
			 .attr('href',permaLink)
				 .text(dateString)
			
				.append(
			  $('<span></span>').text(itemTitle))
				
			 ) )
			 if(i === 5) { // 表示件数の設定
                        return false;}
		 });
	 })
//データ読み込み失敗した場合の処理
.fail(function(){
		 window.alert('データの読み込みに失敗しました');
	 });
 });