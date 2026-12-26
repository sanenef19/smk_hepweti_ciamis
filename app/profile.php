<?php
require_login();
page_title('Profil Pengguna');
?><div class="panel"><h5><?=e(current_user()['name'])?></h5><p><?=e(current_user()['email'])?></p><span class="role-chip"><?=e(current_user()['role'])?></span></div><?php layout_footer(); ?>
