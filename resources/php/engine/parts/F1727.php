<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1727 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
namespace\__storeI64($l6 + 112, 16384);
namespace\__storeI32($l6 + 120, 1024);
F1728::run(($l6 + 56) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, 0, ($l6 + 112) & 0xFFFFFFFF);
$l2 = ($l6 + 56) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l6 + 104)) === 1))) { goto B8; }
$t2 = namespace\__loadI32($l6 + 56);
$t3 = namespace\__loadI64($l6 + 64);
$t4 = namespace\__loadI64($l6 + 72);
F1729::run($t2, $t3, $t4);
F1730::run($l6, $l3, $l4, 1223824, 1223896, $l5, 0);
namespace\__storeI328($l6 + 48, 0);
$l2 = $l6;
B8:
namespace\__copy($__bloodpdfEngineM, $l0, $l2, 56);
$__bloodpdfEngineG0 = ($l6 + 128) & 0xFFFFFFFF;
}
}
