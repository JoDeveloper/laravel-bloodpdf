<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1262 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l8 = ($__bloodpdfEngineG0 - 592) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$t0 = namespace\__loadI64($l1 + 736);
if ((!(($l4 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B24; }
$l9 = (namespace\__loadI32($l1 + 728));
F1263::run(($l8 + 560) & 0xFFFFFFFF, $l1, $l2, $l5);
$l5 = ($l9 + ((($l4 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t3 = namespace\__loadI32($l5 + 1976);
$t4 = namespace\__loadI64((($l5 + 1984) & 0xFFFFFFFF));
$t5 = namespace\__loadI3216U($l5 + 3036);
$t6 = namespace\__loadI328U($l5 + 3073);
$l9 = (F1239::run($l2, $t3, $t4, $t5, $t6, 100.0));
$t8 = namespace\__loadF64($l5 + 2832);
$l10 = (F110::run($l2, $l9, $t8));
$t10 = namespace\__loadF64($l5 + 2832);
$l11 = (F111::run($l2, $l9, $t10));
$l12 = (F1240::run($l2, $l9, $l5));
F138::run(($l8 + 80) & 0xFFFFFFFF, $l5, $l6);
F561::run(($l8 + 8) & 0xFFFFFFFF, $l5, $l6);
$l13 = (namespace\__loadI32($l1 + 4920));
$l2 = ($l13 + 1) & 0xFFFFFFFF;
if ((($l2 === 0))) { goto B23; }
$l14 = (namespace\__loadI328U((($l5 + 2764) & 0xFFFFFFFF)));
$l15 = (namespace\__loadF64($l5 + 2752));
$l16 = (namespace\__loadI328U((($l5 + 2732) & 0xFFFFFFFF)));
$l17 = (namespace\__loadF64($l5 + 2720));
$l18 = (namespace\__loadI328U((($l5 + 2748) & 0xFFFFFFFF)));
$l19 = (namespace\__loadF64($l5 + 2736));
$l20 = (namespace\__loadI328U((($l5 + 2780) & 0xFFFFFFFF)));
$l21 = (namespace\__loadF64($l5 + 2768));
$l22 = (namespace\__loadF64($l8 + 96));
$l23 = (namespace\__loadF64($l8 + 80));
$l24 = (namespace\__loadF64($l8 + 88));
$l25 = (namespace\__loadF64($l8 + 104));
$l6 = (namespace\__loadF64($l8 + 32));
$l26 = (namespace\__loadF64($l8 + 16));
namespace\__storeI32($l1 + 4920, $l2);
F1272::run(($l8 + 320) & 0xFFFFFFFF, $l5);
$l1 = ($l8 + 392) & 0xFFFFFFFF;
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l7 + 16)));
namespace\__storeI64($l1, (namespace\__loadI64($l7)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l7 + 8)));
$l2 = (namespace\__loadI328U($l5 + 3128));
$l27 = (namespace\__loadI64($l8 + 408));
if ((($l27 > 0))) { goto B93; }
if ((($l27 !== -5764607523034234880))) { goto B92; }
B93:
namespace\f115($l1);
B92:
$l15 = (F976::run($l15, $l14));
$l17 = (F976::run($l17, $l16));
$l19 = (F976::run($l19, $l18));
namespace\__storeI32($l8 + 548, $l4);
namespace\__storeI32($l8 + 544, $l13);
namespace\__storeI32($l8 + 552, $l9);
namespace\__storeF64($l8 + 488, $l12);
namespace\__storeF64($l8 + 480, $l12);
$l11 = -$l11;
namespace\__storeF64($l8 + 472, $l11);
namespace\__storeF64($l8 + 464, $l10);
namespace\__storeF64($l8 + 456, $l15 + $l22);
namespace\__storeF64($l8 + 448, $l17 + $l23);
namespace\__storeI64($l8 + 528, 0);
namespace\__storeI64($l8 + 536, 0);
$l15 = (namespace\__loadF64($l8 + 584));
namespace\__storeF64($l8 + 520, $l15);
$l17 = (namespace\__loadF64($l8 + 576));
namespace\__storeF64($l8 + 512, $l17);
$l22 = (namespace\__loadF64($l8 + 568));
namespace\__storeF64($l8 + 504, $l22);
$l23 = (namespace\__loadF64($l8 + 560));
namespace\__storeF64($l8 + 496, $l23);
namespace\__storeI328($l8 + 556, (namespace\__loadI328U($l5 + 3109)));
$l21 = (F976::run($l21, $l20)) + $l25;
namespace\__storeF64($l8 + 416, $l21);
$l19 = $l19 + $l24;
namespace\__storeF64($l8 + 432, $l19);
namespace\__storeF64($l8 + 424, $l6);
namespace\__storeF64($l8 + 440, $l26);
namespace\__storeI328($l8 + 557, $l2);
namespace\__copy($__bloodpdfEngineM, ($l8 + 80) & 0xFFFFFFFF, ($l8 + 320) & 0xFFFFFFFF, 240);
namespace\f115(($l8 + 152) & 0xFFFFFFFF);
namespace\__storeI32($l8 + 16, (F1256::run(($l8 + 80) & 0xFFFFFFFF)));
namespace\__storeI328($l8 + 8, 6);
F1360::run($l3, ($l8 + 8) & 0xFFFFFFFF, ($l8 + 320) & 0xFFFFFFFF, $l4, 4294967295, $l9, ($l2 & 255) ? ($l19 + $l26) : ($l21 + $l6), $l10, $l11, $l12, $l23, $l22, $l17, $l15, $l7, 0, 0.0, 0.0);
namespace\__copy($__bloodpdfEngineM, $l0, ($l8 + 320) & 0xFFFFFFFF, 240);
$__bloodpdfEngineG0 = ($l8 + 592) & 0xFFFFFFFF;
return;
B24:
namespace\f48(502501465, 1);
namespace\__trap();
B23:
namespace\f45(502501465, 89);
namespace\__trap();
}
}
