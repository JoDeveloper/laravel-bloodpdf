<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2261 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F500::run($l0);
F284::run(($l0 + 24) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 64)) === 0))) { goto B9; }
$l2 = (namespace\__loadI64($l0 + 56));
if ((($l2 !== 0))) { goto B13; }
$l3 = ($l0 + 48) & 0xFFFFFFFF;
namespace\__zero24($l3);
goto B9;
B13:
$t4 = namespace\__loadI32($l0 + 48);
namespace\f2349(($l1 + 8) & 0xFFFFFFFF, $t4, $l2, $l2, 4, 2, 1);
$l2 = (namespace\__loadI64($l1 + 8));
$l4 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l0 + 64, (namespace\__loadI64($l1 + 24)));
namespace\__storeI64($l0 + 56, $l4);
namespace\__storeI32($l0 + 52, 0);
namespace\__storeI6432($l0 + 48, $l2);
B9:
F2309::run(($l0 + 72) & 0xFFFFFFFF);
F2862::run(($l0 + 96) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
