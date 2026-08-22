(function (OC, window, $, undefined) {
  'use strict';
  $(function() {
    $.ajaxSetup({
      headers: {
        'requesttoken': OC.requestToken
      }
    });
    
    function scrollToBottom(){
      var html = $('html');
      html.scrollTop(html.prop('scrollHeight'));
    }
    
    var baseUrl = OC.generateUrl('/apps/occweb_v2');
    
    $.get(baseUrl + '/cmd', function(res){
      var completionData = (typeof res === 'object' && res !== null && res.data !== undefined) ? res.data : res;
      
      $('#app-content').terminal(function(command, term) {
        switch (command) {
        case "c":
          this.clear();
          break;
        case "exit":
          this.reset();
          break;
        default:
          var occCommand = {
            command: command
          };
          term.pause();
          $.ajax({
            url: baseUrl + '/cmd',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(occCommand)
          }).done(function (postRes) {
            var out = (typeof postRes === 'object' && postRes !== null && postRes.data !== undefined) ? postRes.data : postRes;
            term.echo('\n' + out).resume();
          }).fail(function (xhr) {
            var out = xhr.responseJSON && xhr.responseJSON.data !== undefined ? xhr.responseJSON.data : xhr.responseText;
            term.echo('\n' + out).resume();
          });
        }
      }, {
        greetings: function (callback) {
          callback('[[;green;]' + new Date().toString().slice(0, 24) + "]\n\nPress [[;#ff5e99;]Enter] for more information on [[;#009ae3;]occ] commands.\n")
        },
        name: 'occ',
        prompt: 'occ $ ',
        completion: completionData,
        onResize: function(){
          scrollToBottom()
        }
      });
    });
    
    $('html').keypress(function(){
      scrollToBottom()
    });
  });
})(OC, window, jQuery);