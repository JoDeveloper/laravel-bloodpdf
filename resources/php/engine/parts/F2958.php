<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2958 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
if ((((namespace\__loadI64($l0 + 144)) === 0))) { goto B7; }
$l2 = (namespace\__loadI64($l0 + 136));
if ((($l2 !== 0))) { goto B11; }
$l3 = ($l0 + 128) & 0xFFFFFFFF;
namespace\__zero24($l3);
goto B7;
B11:
$t4 = namespace\__loadI32($l0 + 128);
namespace\f2349(($l1 + 8) & 0xFFFFFFFF, $t4, $l2, $l2, 96, 8, 1);
$l2 = (namespace\__loadI64($l1 + 8));
$l4 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l0 + 144, (namespace\__loadI64($l1 + 24)));
namespace\__storeI64($l0 + 136, $l4);
namespace\__storeI32($l0 + 132, 0);
namespace\__storeI6432($l0 + 128, $l2);
B7:
F501::run($l0);
F500::run(($l0 + 152) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
