<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1178 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l7 = ($__bloodpdfEngineG0 - 2816) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
F1172::run($l1, $l2, $l3);
$l8 = (namespace\__loadI64($l2 + 2584));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B36; }
$l9 = (namespace\__loadI32($l2 + 2576));
$l10 = (namespace\__loadI64($l1 + 4672));
$l11 = ($l3 & 0xFFFFFFFF);
$l12 = 1;
if ((((namespace\__loadI64($l2 + 2592)) !== 0))) { goto B47; }
namespace\__store24($l7 + 2792, 0, $l8, $l9);
F995::run(($l7 + 2792) & 0xFFFFFFFF, $l8, $l8, 3241625785);
$l9 = (namespace\__loadI32($l7 + 2792));
$l8 = (namespace\__loadI64($l7 + 2800));
namespace\__store24($l2 + 2576, (namespace\__loadI64($l7 + 2808)), $l8, $l9);
$l12 = (int)((($l3 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)));
B47:
$l9 = ($l9 + ((($l11 * 648) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l7 + 2712) & 0xFFFFFFFF, $l9, 80);
namespace\__storeI328($l9, 0);
if ((($l12 === 0))) { goto B35; }
$l12 = (int)(((namespace\__loadI64((($l9 + 160) & 0xFFFFFFFF))) === 0));
$l8 = (namespace\__loadI64((((($l12) ? (($l9 + 128) & 0xFFFFFFFF) : (($l9 + 152) & 0xFFFFFFFF)) + 8) & 0xFFFFFFFF)));
$l13 = (namespace\__loadI64((($l9 + 208) & 0xFFFFFFFF)));
$l14 = (namespace\__loadI64((($l9 + 112) & 0xFFFFFFFF)));
$l15 = (namespace\__loadI64((($l9 + 136) & 0xFFFFFFFF)));
$l16 = (namespace\__loadI64((($l9 + 232) & 0xFFFFFFFF)));
$l17 = (namespace\__loadI64((($l9 + 400) & 0xFFFFFFFF)));
$l18 = (namespace\__loadI64((($l9 + 424) & 0xFFFFFFFF)));
$l12 = (namespace\__loadI32((($l9 + (($l12) ? 128 : 152)) & 0xFFFFFFFF)));
$l19 = (namespace\__loadI328U($l9 + 644));
$l20 = (namespace\__loadI328U($l9 + 643));
$l21 = (namespace\__loadI328U($l9 + 642));
$l22 = (namespace\__loadI328U($l9 + 641));
$l23 = (namespace\__loadF64($l9 + 584));
$l24 = (namespace\__loadI32($l9 + 624));
$l25 = (namespace\__loadI32($l9 + 104));
$l26 = (namespace\__loadI32($l9 + 128));
$l27 = (namespace\__loadI32($l9 + 224));
$l28 = (namespace\__loadI32($l9 + 392));
$l29 = (namespace\__loadI32($l9 + 416));
$l30 = (namespace\__loadI32($l9 + 80));
$l31 = (namespace\__loadI64($l9 + 88));
$l32 = (namespace\__loadI32($l9 + 176));
$l33 = (namespace\__loadI64($l9 + 184));
namespace\__copy($__bloodpdfEngineM, ($l7 + 1952) & 0xFFFFFFFF, $l9, 648);
F1221::run(($l7 + 1952) & 0xFFFFFFFF, $l9);
namespace\__copy($__bloodpdfEngineM, ($l7 + 1304) & 0xFFFFFFFF, $l9, 648);
F1221::run(($l7 + 1304) & 0xFFFFFFFF, $l9);
namespace\__copy($__bloodpdfEngineM, ($l7 + 656) & 0xFFFFFFFF, $l9, 648);
F1221::run(($l7 + 656) & 0xFFFFFFFF, $l9);
namespace\__copy($__bloodpdfEngineM, ($l7 + 8) & 0xFFFFFFFF, $l9, 648);
F1221::run(($l7 + 8) & 0xFFFFFFFF, $l9);
$t34 = namespace\__loadF64($l9 + 600);
$t35 = namespace\__loadF64($l9 + 608);
$t36 = namespace\__loadF64($l9 + 616);
$t37 = namespace\__loadI328U($l9 + 637);
F1222::run(($l7 + 2600) & 0xFFFFFFFF, $l1, $l5, (($l31 === 0)) ? 1299584 : $l30, $l31, $l4, (($l14 === 0)) ? 1299584 : $l25, $l14, (($l15 === 0)) ? 1299584 : $l26, $l15, (($l8 === 0)) ? 1299584 : $l12, $l8, (($l33 === 0)) ? 1299584 : $l32, $l33, $l13, (($l16 === 0)) ? 1299584 : $l27, $l16, $l24, $l23, $l22, $l21, $l20, $l19, (($l17 === 0)) ? 1299584 : $l28, $l17, (($l18 === 0)) ? 1299584 : $l29, $l18, ($l7 + 2416) & 0xFFFFFFFF, ($l7 + 1784) & 0xFFFFFFFF, ($l7 + 1152) & 0xFFFFFFFF, ($l7 + 520) & 0xFFFFFFFF, $t34, $t35, ($l9 + 440) & 0xFFFFFFFF, $t36, 0.0, ($l2 + 2600) & 0xFFFFFFFF, ($l7 + 2712) & 0xFFFFFFFF, $l4, $t37, $l6);
$l8 = (namespace\__loadI64($l2 + 2584));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B34; }
$l12 = (namespace\__loadI32($l2 + 2576));
$l6 = 0;
if ((((namespace\__loadI64($l2 + 2592)) !== 0))) { goto B140; }
namespace\__store24($l7 + 2792, 0, $l8, $l12);
F995::run(($l7 + 2792) & 0xFFFFFFFF, $l8, $l8, 3241625785);
$l12 = (namespace\__loadI32($l7 + 2792));
$l8 = (namespace\__loadI64($l7 + 2800));
$l14 = (namespace\__loadI64($l7 + 2808));
namespace\__store24($l2 + 2576, $l14, $l8, $l12);
$l6 = (int)(($l14 === 0));
B140:
$l9 = ($l12 + ((($l11 * 648) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l9)) !== 1))) { goto B161; }
F989::run($l9);
B161:
namespace\__copy($__bloodpdfEngineM, $l9, ($l7 + 2712) & 0xFFFFFFFF, 80);
$t48 = namespace\__loadI32($l9 + 320);
$l14 = (namespace\__loadI64($l9 + 328));
F1177::run($l1, ($l7 + 2600) & 0xFFFFFFFF, (($l14 === 0)) ? 1299584 : $t48, $l14);
if ((!(($l3 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B33; }
$t51 = namespace\__loadI64($l9 + 528);
if ((!(($l4 ^ \PHP_INT_MIN) < ($t51 ^ \PHP_INT_MIN)))) { goto B175; }
F377::run(($l1 + 4664) & 0xFFFFFFFF, $l10);
goto B31;
B175:
$l3 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
if (((((int)(($l3 === 0))) === 0))) { goto B32; }
namespace\f45(1620812892, 206);
namespace\__trap();
B36:
namespace\f48(1620812892, 15);
namespace\__trap();
B35:
namespace\f48(1620812892, 20);
namespace\__trap();
B34:
namespace\f48(1620812892, 171);
namespace\__trap();
B33:
namespace\f48(1620812892, 191);
namespace\__trap();
B32:
if ((($l6 === 0))) { goto B200; }
namespace\__store24($l7 + 2792, 0, $l8, $l12);
F995::run(($l7 + 2792) & 0xFFFFFFFF, $l8, $l8, 3241625785);
$l12 = (namespace\__loadI32($l7 + 2792));
$l4 = (namespace\__loadI64($l7 + 2800));
namespace\__store24($l2 + 2576, (namespace\__loadI64($l7 + 2808)), $l4, $l12);
B200:
namespace\__storeI64((($l12 + ((($l11 * 648) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 528, $l3);
B31:
namespace\__copy($__bloodpdfEngineM, $l0, ($l7 + 2600) & 0xFFFFFFFF, 112);
$__bloodpdfEngineG0 = ($l7 + 2816) & 0xFFFFFFFF;
}
}
