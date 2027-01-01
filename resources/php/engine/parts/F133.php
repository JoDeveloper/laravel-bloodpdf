<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F133 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15) {
global $__bloodpdfEngineG0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l16 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l16;
$t0 = namespace\__loadI64($l0 + 264);
$t1 = namespace\__loadI32($l0 + 304);
$l1 = (($l1 === 4294967295)) ? $t1 : $l1;
if ((!(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B9; }
namespace\__storeI64($l16 + 112, 0);
namespace\__storeI64($l16 + 120, 0);
namespace\__storeI64($l16 + 128, 0);
namespace\__storeI64($l16 + 136, 0);
$l17 = ((namespace\__loadI32($l0 + 256)) + ((($l1 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F143::run(($l16 + 144) & 0xFFFFFFFF, $l17, $l14);
F144::run(($l16 + 176) & 0xFFFFFFFF, $l17);
$l17 = ($l0 + 2000) & 0xFFFFFFFF;
$l18 = (F145::run($l17, ($l16 + 112) & 0xFFFFFFFF));
$l14 = $l6 + $l7;
namespace\__storeF64($l16 + 104, ($l14 + $l8) + $l9);
namespace\__storeF64($l16 + 96, $l10);
$l6 = $l5 - $l6;
namespace\__storeF64($l16 + 88, $l6 - $l8);
namespace\__storeF64($l16 + 80, $l3);
namespace\__storeI64($l16 + 24, 0);
namespace\__storeI64($l16 + 32, 0);
namespace\__storeI64($l16 + 40, 0);
F146::run(($l16 + 208) & 0xFFFFFFFF, 1, ($l16 + 80) & 0xFFFFFFFF, $l1, $l18, $l12, $l13, ($l16 + 24) & 0xFFFFFFFF);
namespace\__storeF64($l16 + 72, $l14);
namespace\__storeF64($l16 + 64, $l11);
namespace\__storeF64($l16 + 56, $l6);
namespace\__storeF64($l16 + 48, $l4);
$l1 = ($l0 + 3080) & 0xFFFFFFFF;
F147::run(($l16 + 208) & 0xFFFFFFFF, ($l16 + 48) & 0xFFFFFFFF, $l17, $l1);
$l19 = (namespace\__loadI64($l2 + 16));
$t6 = namespace\__loadI64($l2 + 8);
if (((((($l19 < -6917529027641081856)) ? (((($l19 >> 56) & 255)) & 31) : $t6) === 0))) { goto B42; }
$l19 = (F148::run(($l16 + 208) & 0xFFFFFFFF, $l1));
$l20 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l16 + 16, $l20);
namespace\__storeI64($l16 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l16, (namespace\__loadI64($l2)));
if ((($l20 > 0))) { goto B58; }
if ((($l20 !== -5764607523034234880))) { goto B57; }
B58:
namespace\f73($l16);
B57:
$l20 = (namespace\__loadI64($l0 + 3088));
if ((!(($l19 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B8; }
$l2 = (namespace\__loadI32($l0 + 3080));
if ((((namespace\__loadI64($l0 + 3096)) !== 0))) { goto B72; }
namespace\__store24($l16 + 312, 0, $l20, $l2);
namespace\f149(($l16 + 312) & 0xFFFFFFFF, $l20, $l20, 1864564431);
$l2 = (namespace\__loadI32($l16 + 312));
$l20 = (namespace\__loadI64($l16 + 320));
namespace\__store24($l0 + 3080, (namespace\__loadI64($l16 + 328)), $l20, $l2);
B72:
$l2 = ($l2 + (namespace\__mul32((($l19 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l0 = ($l2 + 264) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l2 + 280) & 0xFFFFFFFF))) < 1))) { goto B93; }
namespace\f64($l0);
B93:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l16 + 16)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l16 + 8)));
namespace\__storeI64($l0, (namespace\__loadI64($l16)));
B42:
namespace\f114($l15, ($l16 + 208) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l16 + 336) & 0xFFFFFFFF;
return;
B9:
namespace\f48(932282215, 11);
namespace\__trap();
B8:
namespace\f48(932282215, 77);
namespace\__trap();
}
}
