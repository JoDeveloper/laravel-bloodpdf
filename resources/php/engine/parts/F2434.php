<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2434 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 576) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = ($l3 + 1944) & 0xFFFFFFFF;
$l8 = ($l3 + 2192) & 0xFFFFFFFF;
$l9 = ($l3 + 1328) & 0xFFFFFFFF;
$l10 = ($l6 + 408) & 0xFFFFFFFF;
$l11 = ((($l6 + 240) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l12 = (namespace\__loadI64($l0 + 40));
$l13 = 107;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = $l14;
if ((($l12 !== $l15))) { goto B40; }
$l16 = 0;
$l15 = $l12;
goto B37;
B40:
$l17 = (namespace\__loadI32($l0 + 32));
if ((((namespace\__loadI328U((($l17 + $l13) & 0xFFFFFFFF))) !== 1))) { goto B48; }
$l16 = $l15;
goto B37;
B48:
$l14 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
$l16 = $l15;
$l13 = ($l13 + 112) & 0xFFFFFFFF;
if (((((F1208::run(((($l17 + $l13) & 0xFFFFFFFF) + 4294967077) & 0xFFFFFFFF, 0)) & 1) === 0))) { continue 1; }
break;
}
B37:
$l18 = (namespace\__loadI328U($l0 + 106));
$l17 = (namespace\__loadI32($l0 + 84));
F703::run(($l6 + 464) & 0xFFFFFFFF, $l18, $l17);
namespace\__storeI64($l6 + 488, 0);
namespace\__storeI32($l6 + 564, (namespace\__loadI32($l0 + 100)));
namespace\__storeI64($l6 + 556, (namespace\__loadI64($l0 + 92)));
$l13 = (namespace\__loadI32($l0 + 88));
namespace\__storeI32($l6 + 552, $l13);
$l19 = (namespace\__loadF64($l0 + 16));
namespace\__storeF64($l6 + 480, $l19);
$l20 = (namespace\__loadF64($l0 + 8));
namespace\__storeF64($l6 + 472, $l20);
namespace\__storeF64($l6 + 464, (namespace\__loadF64($l0)));
$l21 = (namespace\__loadI3216U($l0 + 104));
namespace\__storeI3216($l6 + 568, $l21);
$t16 = namespace\__loadI32($l3 + 2840);
$l14 = (namespace\__loadI64($l3 + 2848));
F755::run(($l6 + 432) & 0xFFFFFFFF, ($l6 + 464) & 0xFFFFFFFF, $l9, $l8, $l7, (($l14 === 0)) ? 1299584 : $t16, $l14, $l4, 0);
$t18 = namespace\__loadI64($l3 + 2328);
if ((!(($l13 ^ \PHP_INT_MIN) < ($t18 ^ \PHP_INT_MIN)))) { goto B94; }
$l22 = ((namespace\__loadI32($l3 + 2320)) + ((($l13 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l23 = (namespace\__loadF64($l22 + 64));
$l24 = (namespace\__loadF64($l22 + 32));
$l13 = 1;
if (($l21 & 65535)) { goto B105; }
$l13 = (F1491::run($l0));
B105:
$t25 = namespace\__loadI64($l3 + 1592);
if ((!(($l17 ^ \PHP_INT_MIN) < ($t25 ^ \PHP_INT_MIN)))) { goto B30; }
$l25 = ((namespace\__loadI32($l3 + 1584)) + ((($l17 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F561::run(($l6 + 208) & 0xFFFFFFFF, $l25, $l1);
namespace\__copy($__bloodpdfEngineM, ($l6 + 240) & 0xFFFFFFFF, ($l6 + 464) & 0xFFFFFFFF, 112);
$l1 = (namespace\__loadF64($l6 + 224));
namespace\__storeI64($l11, (namespace\__loadI64($l6 + 432)));
namespace\__storeI64($l11 + 8, (namespace\__loadI64($l6 + 440)));
namespace\__storeI64($l11 + 16, (namespace\__loadI64($l6 + 448)));
namespace\__storeI64($l11 + 24, (namespace\__loadI64($l6 + 456)));
$l14 = 0;
namespace\__storeI64($l10, 0);
namespace\__storeI64($l10 + 8, 0);
namespace\__storeI328($l6 + 424, $l13 & 1);
namespace\__storeF64($l6 + 384, $l2);
namespace\__storeF64($l6 + 400, $l24 + ($l20 + $l23));
namespace\__storeF64($l6 + 392, $l1);
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === $l14))) { goto B136; }
$l17 = (namespace\__loadI32($l0 + 32));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B144; }
if ((($l16 === $l14))) { goto B143; }
if ((((int)((($l18 & 255) === 6))) & ((int)((($l16 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))))) { goto B143; }
B144:
$l17 = ($l17 + $l13) & 0xFFFFFFFF;
F1202::run(($l6 + 240) & 0xFFFFFFFF, $l17, 0.0, 0.0, $l3, $l4);
$l21 = ($l17 + 84) & 0xFFFFFFFF;
if (((((F2431::run((namespace\__loadI32($l21)), $l3)) & 1) === 0))) { goto B143; }
$l20 = (F2435::run((namespace\__loadI32($l21)), $l3));
$t43 = namespace\__loadF64((($l17 + 8) & 0xFFFFFFFF));
F2429::run(($l6 + 240) & 0xFFFFFFFF, $l17, $t43 - $l20, $l3);
B143:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l13 = ($l13 + 112) & 0xFFFFFFFF;
continue 1;
}
B136:
namespace\__copy($__bloodpdfEngineM, ($l6 + 16) & 0xFFFFFFFF, ($l6 + 240) & 0xFFFFFFFF, 192);
$t44 = F247::run($l5, 192, 403100023);
namespace\__copy($__bloodpdfEngineM, $t44, ($l6 + 16) & 0xFFFFFFFF, 192);
if ((!(($l15 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B29; }
if (((($l18 & 255) === 6))) { goto B29; }
$l1 = (namespace\__loadF64($l22 + 88));
$l23 = (namespace\__loadF64($l22 + 72));
$l24 = (namespace\__loadF64($l22 + 56));
$l26 = (namespace\__loadF64($l22 + 40));
namespace\f562($l6, ($l25 + 1496) & 0xFFFFFFFF, $l2);
$l20 = -1.0;
if ((((namespace\__loadI64($l6)) !== 1))) { goto B187; }
$t53 = namespace\__loadI328U((($l25 + 3061) & 0xFFFFFFFF));
$t54 = namespace\__loadI64($l6 + 8);
$l20 = (namespace\__loadF64($l22 + 32));
$l27 = (namespace\__loadF64($l22 + 48));
$l28 = (namespace\__loadF64($l22 + 64));
$l29 = (namespace\__loadF64($l22 + 80));
$t59 = F1254::run($t53, \unpack('e', \pack('q', $t54))[1], $l20, $l27, $l28, $l29);
$l20 = (F1161::run($l25, $t59, $l2, $l20, $l27, $l28, $l29));
B187:
if ((!(($l16 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B28; }
$l0 = ((namespace\__loadI32($l0 + 32)) + (namespace\__mul32((($l16 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$l1 = ((($l19 - $l1) - $l23) - $l24) - $l26;
$l2 = $l20;
continue 1;
B94:
break;
}
namespace\f48(1118694944, 61);
namespace\__trap();
B30:
namespace\f48(1118694944, 92);
namespace\__trap();
B29:
$__bloodpdfEngineG0 = ($l6 + 576) & 0xFFFFFFFF;
return;
B28:
namespace\f48(201550011, 110);
namespace\__trap();
}
}
