<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F775 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l10 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
namespace\__zero24($l10 + 40);
namespace\f70($l10, 0, 0, 0, 112, 2349545625);
$l11 = (namespace\__loadI64($l10 + 8));
$l12 = (namespace\__loadI32($l10));
namespace\__copy($__bloodpdfEngineM, $l12, $l1, 112);
namespace\__store24($l10 + 16, $l11, 1, $l12);
$t2 = namespace\__loadI32($l5);
$l11 = (namespace\__loadI64($l5 + 8));
F1723::run(($l10 + 40) & 0xFFFFFFFF, ($l10 + 16) & 0xFFFFFFFF, $l2, $l3, (($l11 === 0)) ? 1299584 : $t2, $l11, $l4, $l6, 0);
F1842::run($l0, ($l10 + 40) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9);
$t4 = namespace\__loadI32($l10 + 40);
$t5 = namespace\__loadI64($l10 + 48);
$t6 = namespace\__loadI64($l10 + 56);
F2453::run($t4, $t5, $t6);
$__bloodpdfEngineG0 = ($l10 + 64) & 0xFFFFFFFF;
}
}
