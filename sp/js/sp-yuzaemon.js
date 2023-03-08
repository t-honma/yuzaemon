/* SPグローバルメニューの開閉 ---------------------------------*/
$(function(){
    $(".menu").click(function(){
    	$(this).toggleClass("active");
        $(".child").slideToggle(300);
    });
});

// メインビジュアルの高さ指定
$(function(){
  var nH = $('#header').innerHeight();// ナビの高さを取得

  var wH = $(window).height();// 表示画面の高さを取得

  var hH = wH - nH;// 表示画面とナビエリアの差分を算出

  $('.mainvisual-top').css('height', hH + 'px');// 算出した差分をヘッダーエリアの高さに指定
});