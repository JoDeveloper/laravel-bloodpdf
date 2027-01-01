<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F216 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F236::run(($l3 + 24) & 0xFFFFFFFF, $l0);
if ((((namespace\__loadI328U($l3 + 24)) === 0))) { goto B11; }
namespace\__storeI64($l3 + 72, (namespace\__loadI64($l3 + 48)));
namespace\__storeI64($l3 + 64, (namespace\__loadI64($l3 + 40)));
namespace\__storeI64($l3 + 56, (namespace\__loadI64($l3 + 32)));
$l4 = ($l3 + 32) & 0xFFFFFFFF;
if (((((namespace\f885($l4, 1246968)) & 1) === 0))) { goto B23; }
$l5 = (namespace\__loadI64($l3 + 72));
$l6 = (($l5 >> 56) & 255);
$l7 = (namespace\__loadI64($l3 + 64));
$l8 = (int)(($l5 < -6917529027641081856));
if ((!namespace\__ltu64(1, (($l8) ? ($l6 & 30) : $l7)))) { goto B28; }
$t10 = namespace\__loadI32($l3 + 56);
$l0 = ($l8) ? (($l3 + 56) & 0xFFFFFFFF) : $t10;
$l5 = namespace\__add64((($l8) ? ($l6 & 31) : $l7), -1);
$t11 = namespace\__loadI328S((($l0 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t11 >= 0x80000000 ? $t11 - 0x100000000 : $t11) <= namespace\__s32(4294967231)))) { goto B22; }
namespace\__storeI64($l3 + 16, -5764607523034234880);
namespace\__storeI64($l3 + 8, $l5);
namespace\__storeI32($l3 + 4, 0);
namespace\__storeI32($l3, $l0);
$l2 = (F2366::run($l3, 0.0));
if ((((namespace\__loadI64($l3 + 72)) < 1))) { goto B49; }
namespace\f64(($l3 + 56) & 0xFFFFFFFF);
B49:
$l2 = namespace\__fdiv(($l1 * $l2), (100.0));
goto B10;
B28:
if ((($l5 < 1))) { goto B11; }
goto B21;
B23:
if ((((namespace\__loadI64($l3 + 72)) >= 1))) { goto B21; }
goto B11;
B22:
namespace\f52(1014174663, 18);
namespace\__trap();
B21:
namespace\f64($l4);
B11:
$l2 = (namespace\f196($l0, $l2));
B10:
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
return $l2;
}
}
