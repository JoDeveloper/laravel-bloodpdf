<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1980 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\f65(($l2 + 80) & 0xFFFFFFFF, $l1);
$l3 = (namespace\__loadI64($l2 + 96));
namespace\__storeI64($l2 + 216, $l3);
$l4 = (namespace\__loadI64($l2 + 88));
namespace\__storeI64($l2 + 208, $l4);
namespace\__storeI32($l2 + 204, (namespace\__loadI32($l2 + 84)));
$l1 = (namespace\__loadI32($l2 + 80));
namespace\__storeI32($l2 + 200, $l1);
F1885::run(($l2 + 176) & 0xFFFFFFFF, ($l2 + 200) & 0xFFFFFFFF, 0);
if ((((namespace\__loadI328U($l2 + 176)) !== 1))) { goto B23; }
$l5 = (namespace\__loadI64($l2 + 192));
$l6 = (namespace\__loadF64($l2 + 184));
namespace\__storeI32($l2 + 108, 0);
namespace\__storeI64($l2 + 120, (($l3 === 0)) ? 0 : -5764607523034234880);
$l7 = (int)(($l3 < -6917529027641081856));
namespace\__storeI32($l2 + 104, ($l7) ? (($l2 + 200) & 0xFFFFFFFF) : $l1);
$l3 = ($l7) ? (((($l3 >> 56) & 255)) & 31) : $l4;
namespace\__storeI64($l2 + 112, $l3);
if (((($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B37; }
namespace\f521(($l2 + 56) & 0xFFFFFFFF, ($l2 + 104) & 0xFFFFFFFF, $l5, $l3, 1, 1479926413);
namespace\__storeI64($l2 + 168, (namespace\__loadI64($l2 + 72)));
namespace\__storeI64($l2 + 160, (namespace\__loadI64($l2 + 64)));
namespace\__storeI64($l2 + 152, (namespace\__loadI64($l2 + 56)));
namespace\f65(($l2 + 32) & 0xFFFFFFFF, ($l2 + 152) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l2 + 48));
namespace\__storeI64($l2 + 144, $l3);
namespace\__storeI64($l2 + 136, (namespace\__loadI64($l2 + 40)));
namespace\__storeI64($l2 + 128, (namespace\__loadI64($l2 + 32)));
if ((((namespace\__loadI64($l2 + 216)) < 1))) { goto B55; }
namespace\f64(($l2 + 200) & 0xFFFFFFFF);
B55:
F1744::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 128) & 0xFFFFFFFF);
$l1 = (namespace\__loadI32($l2 + 8));
$l4 = (namespace\__loadI64($l2 + 16));
namespace\__store24($l0 + 16, (namespace\__loadI64($l2 + 24)), $l4, $l1);
if ((($l3 < 1))) { goto B71; }
namespace\f64(($l2 + 128) & 0xFFFFFFFF);
B71:
namespace\__storeF64($l0 + 8, $l6);
$l1 = 1;
goto B22;
B37:
namespace\f48(739963206, 14);
namespace\__trap();
B23:
$l1 = 0;
if ((($l3 < 1))) { goto B22; }
namespace\f64(($l2 + 200) & 0xFFFFFFFF);
B22:
namespace\__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l2 + 224) & 0xFFFFFFFF;
}
}
