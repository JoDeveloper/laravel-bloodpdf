<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F127 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15) {
global $__bloodpdfEngineG0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l16 = ($__bloodpdfEngineG0 - 352) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l16;
$t0 = namespace\__loadI64($l0 + 736);
$t1 = namespace\__loadI32($l0 + 776);
$l1 = (($l1 === 4294967295)) ? $t1 : $l1;
if ((!(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B8; }
namespace\__storeI64($l16 + 120, 0);
namespace\__storeI64($l16 + 128, 0);
namespace\__storeI64($l16 + 136, 0);
namespace\__storeI64($l16 + 144, 0);
$l17 = ((namespace\__loadI32($l0 + 728)) + ((($l1 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F138::run(($l16 + 152) & 0xFFFFFFFF, $l17, $l14);
F139::run(($l16 + 184) & 0xFFFFFFFF, $l17);
$l17 = (F140::run(($l0 + 3024) & 0xFFFFFFFF, ($l16 + 120) & 0xFFFFFFFF));
$l14 = $l6 + $l7;
namespace\__storeF64($l16 + 112, ($l14 + $l8) + $l9);
namespace\__storeF64($l16 + 104, $l10);
$l6 = $l5 - $l6;
namespace\__storeF64($l16 + 96, $l6 - $l8);
namespace\__storeF64($l16 + 88, $l3);
namespace\__storeI64($l16 + 32, 0);
namespace\__storeI64($l16 + 40, 0);
namespace\__storeI64($l16 + 48, 0);
F141::run(($l16 + 216) & 0xFFFFFFFF, 1, ($l16 + 88) & 0xFFFFFFFF, $l1, $l17, $l12, $l13, ($l16 + 32) & 0xFFFFFFFF);
namespace\__storeF64($l16 + 80, $l14);
namespace\__storeF64($l16 + 72, $l11);
namespace\__storeF64($l16 + 64, $l6);
namespace\__storeF64($l16 + 56, $l4);
$t5 = namespace\__loadI32($l0 + 3152);
$t6 = namespace\__loadI64($l0 + 3160);
$l1 = ($l0 + 4352) & 0xFFFFFFFF;
F142::run(($l16 + 216) & 0xFFFFFFFF, ($l16 + 56) & 0xFFFFFFFF, $t5, $t6, $l1);
$l18 = (namespace\__loadI64($l2 + 16));
$t8 = namespace\__loadI64($l2 + 8);
if (((((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $t8) === 0))) { goto B42; }
$l18 = (F143::run(($l16 + 216) & 0xFFFFFFFF, $l1));
$l19 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l16 + 24, $l19);
namespace\__storeI64($l16 + 16, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l16 + 8, (namespace\__loadI64($l2)));
if ((($l19 > 0))) { goto B58; }
if ((($l19 !== -5764607523034234880))) { goto B57; }
B58:
namespace\f115(($l16 + 8) & 0xFFFFFFFF);
B57:
$l19 = (namespace\__loadI64($l0 + 4360));
if ((!(($l18 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B7; }
$l2 = (namespace\__loadI32($l0 + 4352));
if ((((namespace\__loadI64($l0 + 4368)) !== 0))) { goto B72; }
namespace\__store24($l16 + 328, 0, $l19, $l2);
namespace\f144(($l16 + 328) & 0xFFFFFFFF, $l19, $l19, 1864564431);
$l2 = (namespace\__loadI32($l16 + 328));
$l19 = (namespace\__loadI64($l16 + 336));
namespace\__store24($l0 + 4352, (namespace\__loadI64($l16 + 344)), $l19, $l2);
B72:
$l2 = ($l2 + (namespace\__mul32((($l18 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l0 = ($l2 + 264) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l2 + 280)) < 1))) { goto B93; }
namespace\f64($l0);
B93:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l16 + 24)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l16 + 16)));
namespace\__storeI64($l0, (namespace\__loadI64($l16 + 8)));
B42:
namespace\f145($l15, ($l16 + 216) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l16 + 352) & 0xFFFFFFFF;
return;
B8:
namespace\f48(932282215, 11);
namespace\__trap();
B7:
namespace\f48(932282215, 77);
namespace\__trap();
}
}
