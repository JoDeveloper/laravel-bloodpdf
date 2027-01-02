<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1567 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = ($__bloodpdfEngineG0 - 9456) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = namespace\__loadI32($l0 + 728);
$t1 = namespace\__loadI64($l0 + 736);
F554::run(($l2 + 6304) & 0xFFFFFFFF, $t0, $t1, $l1);
F1022::run(($l2 + 3152) & 0xFFFFFFFF, ($l2 + 6304) & 0xFFFFFFFF);
namespace\__storeI328($l2 + 6211, 0);
$l1 = (F1029::run(($l2 + 6304) & 0xFFFFFFFF, $l1, ($l2 + 3152) & 0xFFFFFFFF));
namespace\f888(($l2 + 6304) & 0xFFFFFFFF);
namespace\__storeI32($l2 + 6164, $l1);
namespace\__copy($__bloodpdfEngineM, $l2, ($l2 + 3152) & 0xFFFFFFFF, 3152);
$l0 = (F134::run(($l0 + 472) & 0xFFFFFFFF, $l2));
$__bloodpdfEngineG0 = ($l2 + 9456) & 0xFFFFFFFF;
return $l0;
}
}
