<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F176 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
$l4 = 0;
if ((((namespace\__loadI328U($l1)) !== 2))) { goto B9; }
$l3 = (namespace\__loadI64($l1 + 16));
$l5 = (namespace\__loadI32($l1 + 8));
$l4 = (namespace\__loadI64($l1 + 24));
namespace\__storeI64($l2 + 224, 0);
namespace\__storeI64($l2 + 232, 0);
$l6 = (int)(($l4 < -6917529027641081856));
$l1 = ($l6) ? (($l1 + 8) & 0xFFFFFFFF) : $l5;
$l3 = ($l6) ? (((($l4 >> 56) & 255)) & 31) : $l3;
$l7 = (F2727::run($l1, $l3, 0, ($l2 + 232) & 0xFFFFFFFF));
if ((($l7 === 0))) { goto B25; }
$l4 = (namespace\__loadI64($l2 + 232));
goto B24;
B25:
F2728::run(($l2 + 144) & 0xFFFFFFFF, $l1, $l3, ($l2 + 224) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l2 + 152));
if (((namespace\__loadI328U($l2 + 144)))) { goto B23; }
$l7 = (namespace\__loadI64($l2 + 224));
B24:
F169::run(($l2 + 144) & 0xFFFFFFFF, $l1, $l3, $l7);
if (((namespace\__loadI328U($l2 + 144)))) { goto B22; }
$l3 = 1;
goto B9;
B23:
namespace\__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, ($l2 + 160) & 0xFFFFFFFF, 64);
goto B21;
B22:
$l4 = (namespace\__loadI64($l2 + 152));
namespace\__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, ($l2 + 160) & 0xFFFFFFFF, 64);
B21:
namespace\__storeI64($l2 + 72, $l4);
namespace\__copy($__bloodpdfEngineM, ($l2 + 80) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF, 64);
F174::run(($l2 + 72) & 0xFFFFFFFF);
$l3 = 0;
$l4 = 0;
B9:
namespace\__storeI64($l0 + 8, $l4);
namespace\__storeI64($l0, $l3);
$__bloodpdfEngineG0 = ($l2 + 240) & 0xFFFFFFFF;
}
}
