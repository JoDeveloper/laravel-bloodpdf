<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2103 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\__zero24($l3 + 120);
if ((($l2 <= 15))) { goto B14; }
namespace\__zero24($l0);
goto B13;
B14:
F1028::run(($l3 + 96) & 0xFFFFFFFF, $l1, 44);
$l1 = ($l2 + 1) & 0xFFFFFFFF;
$l4 = ($l3 + 16) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l3 + 112));
$l6 = (namespace\__loadI64($l3 + 104));
$l7 = $l6;
$l8 = (namespace\__loadI32($l3 + 96));
$l2 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B37; }
F1764::run(($l3 + 8) & 0xFFFFFFFF, $l2, $l1);
if ((((namespace\__loadI328U($l3 + 8)) === 0))) { goto B35; }
if (((namespace\__loadI328U($l3 + 92)))) { goto B36; }
$t9 = namespace\f74(($l3 + 120) & 0xFFFFFFFF, 80, 1233380763);
namespace\__copy($__bloodpdfEngineM, $t9, $l4, 80);
goto B35;
B37:
namespace\f325($l8, $l6, $l5);
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 136)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 128)));
namespace\__storeI64($l0, (namespace\__loadI64($l3 + 120)));
goto B13;
B36:
F2106::run($l4);
B35:
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
B13:
$__bloodpdfEngineG0 = ($l3 + 144) & 0xFFFFFFFF;
}
}
