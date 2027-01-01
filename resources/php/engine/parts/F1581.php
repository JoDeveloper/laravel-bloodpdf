<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1581 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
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
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l12 = ($__bloodpdfEngineG0 - 496) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
namespace\__zero24($l12 + 472);
$l13 = ((($l12 + 408) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l14 = ((($l12 + 440) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l15 = ((($l12 + 344) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l16 = ((($l12 + 376) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l17 = ((($l12 + 312) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l18 = ((($l12 + 128) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l19 = (($l12 + 256) & 0xFFFFFFFF) | 1;
$l20 = ($l12 + 268) & 0xFFFFFFFF;
$l21 = ((($l12 + 256) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B30; }
$l22 = 32;
$t2 = (namespace\__loadI328U($l1));
if ($t2 === 0) { goto B53; } elseif ($t2 === 1) { goto B48; } elseif ($t2 === 2) { goto B52; } elseif ($t2 === 3) { goto B56; } elseif ($t2 === 4) { goto B51; } elseif ($t2 === 5) { goto B54; } elseif ($t2 === 6) { goto B55; } elseif ($t2 === 7) { goto B50; } elseif ($t2 === 8) { goto B49; } elseif ($t2 === 9) { goto B36; } elseif ($t2 === 10) { goto B36; } elseif ($t2 === 11) { goto B36; } elseif ($t2 === 12) { goto B36; } elseif ($t2 === 13) { goto B36; } elseif ($t2 === 14) { goto B36; } elseif ($t2 === 15) { goto B36; } else { goto B53; }
B56:
$l23 = (namespace\__loadI64((($l1 + 24) & 0xFFFFFFFF)));
$t4 = namespace\__loadI64((($l1 + 16) & 0xFFFFFFFF));
$l22 = (int)(($l23 < -6917529027641081856));
if ((((($l22) ? (((($l23 >> 56) & 255)) & 31) : $t4) !== 5))) { goto B36; }
$l24 = ($l1 + 8) & 0xFFFFFFFF;
$t6 = namespace\__loadI32($l24);
if (((namespace\f21(($l22) ? $l24 : $t6, 1058631, 5)))) { goto B36; }
if (((((F1592::run(($l12 + 472) & 0xFFFFFFFF, $l5)) & 1) === 0))) { goto B36; }
goto B30;
B55:
$l22 = 56;
B54:
$l23 = (namespace\__loadI64((($l1 + 24) & 0xFFFFFFFF)));
$t12 = namespace\__loadI64((($l1 + 16) & 0xFFFFFFFF));
$l25 = (int)(($l23 < -6917529027641081856));
$l23 = namespace\__add64((($l25) ? (((($l23 >> 56) & 255)) & 31) : $t12), -4);
if ((((1 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B36; }
$l24 = ($l1 + 8) & 0xFFFFFFFF;
$l22 = (namespace\__loadI328U((($l1 + $l22) & 0xFFFFFFFF)));
$t15 = ($l23 & 0xFFFFFFFF);
if ($t15 === 0) { goto B90; } elseif ($t15 === 1) { goto B89; } else { goto B90; }
B90:
$t16 = namespace\__loadI32($l24);
if ((((namespace\__loadI32((($l25) ? $l24 : $t16))) !== 1701273968))) { goto B36; }
F801::run(($l12 + 80) & 0xFFFFFFFF, $l22, $l3);
namespace\__storeI64($l12 + 200, (namespace\__loadI64($l12 + 96)));
namespace\__storeI64($l12 + 192, (namespace\__loadI64($l12 + 88)));
namespace\__storeI64($l12 + 184, (namespace\__loadI64($l12 + 80)));
$l22 = (F1592::run(($l12 + 472) & 0xFFFFFFFF, ($l12 + 184) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l12 + 200)) < 1))) { goto B40; }
namespace\f64(($l12 + 184) & 0xFFFFFFFF);
if (((($l22 & 1) === 0))) { goto B36; }
goto B30;
B89:
$t26 = namespace\__loadI32($l24);
if (((namespace\f21(($l25) ? $l24 : $t26, 1053273, 5)))) { goto B36; }
F801::run(($l12 + 104) & 0xFFFFFFFF, $l22, $l4);
namespace\__storeI64($l12 + 176, (namespace\__loadI64($l12 + 120)));
namespace\__storeI64($l12 + 168, (namespace\__loadI64($l12 + 112)));
namespace\__storeI64($l12 + 160, (namespace\__loadI64($l12 + 104)));
$l22 = (F1592::run(($l12 + 472) & 0xFFFFFFFF, ($l12 + 160) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l12 + 176)) < 1))) { goto B40; }
namespace\f64(($l12 + 160) & 0xFFFFFFFF);
if (((($l22 & 1) === 0))) { goto B36; }
goto B30;
B53:
if (((((F1592::run(($l12 + 472) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF)) & 1) === 0))) { goto B36; }
goto B30;
B52:
F1593::run(($l12 + 56) & 0xFFFFFFFF, $l4);
namespace\__storeI64($l12 + 224, (namespace\__loadI64($l12 + 72)));
namespace\__storeI64($l12 + 216, (namespace\__loadI64($l12 + 64)));
namespace\__storeI64($l12 + 208, (namespace\__loadI64($l12 + 56)));
$l22 = (F1592::run(($l12 + 472) & 0xFFFFFFFF, ($l12 + 208) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l12 + 224)) < 1))) { goto B40; }
namespace\f64(($l12 + 208) & 0xFFFFFFFF);
if (((($l22 & 1) === 0))) { goto B36; }
goto B30;
B51:
$l22 = ($l1 + 8) & 0xFFFFFFFF;
$t46 = (namespace\__loadI328U((($l1 + 32) & 0xFFFFFFFF)));
if ($t46 === 0) { goto B44; } elseif ($t46 === 1) { goto B47; } elseif ($t46 === 2) { goto B45; } elseif ($t46 === 3) { goto B46; } else { goto B44; }
B50:
if (((((F1592::run(($l12 + 472) & 0xFFFFFFFF, 1221160)) & 1) === 0))) { goto B36; }
goto B30;
B49:
if (((F1592::run(($l12 + 472) & 0xFFFFFFFF, 1221184)) & 1)) { goto B30; }
goto B36;
B48:
F1593::run(($l12 + 32) & 0xFFFFFFFF, $l3);
namespace\__storeI64($l12 + 248, (namespace\__loadI64($l12 + 48)));
namespace\__storeI64($l12 + 240, (namespace\__loadI64($l12 + 40)));
namespace\__storeI64($l12 + 232, (namespace\__loadI64($l12 + 32)));
$l22 = (F1592::run(($l12 + 472) & 0xFFFFFFFF, ($l12 + 232) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l12 + 248)) < 1))) { goto B40; }
namespace\f64(($l12 + 232) & 0xFFFFFFFF);
if (((($l22 & 1) === 0))) { goto B36; }
goto B30;
B47:
F1594::run(($l12 + 256) & 0xFFFFFFFF, $l6, $l7, $l22);
$l24 = (namespace\__loadI328U($l12 + 256));
namespace\__storeI64($l12 + 151, (namespace\__loadI64($l19 + 23)));
namespace\__storeI64($l12 + 144, (namespace\__loadI64($l19 + 16)));
namespace\__storeI64($l12 + 136, (namespace\__loadI64($l19 + 8)));
namespace\__storeI64($l12 + 128, (namespace\__loadI64($l19)));
if (($l24)) { goto B41; }
goto B37;
B46:
if (((((F1595::run($l8, $l9, $l22)) & 1) === 0))) { goto B205; }
namespace\__storeI64($l20, 0);
namespace\__storeI64($l20 + 8, 0);
namespace\__storeI32($l20 + 16, 0);
namespace\__storeI32($l12 + 264, 1097744);
goto B42;
B205:
F1594::run(($l12 + 312) & 0xFFFFFFFF, $l6, $l7, $l22);
$l24 = $l17;
if (((namespace\__loadI328U($l12 + 312)))) { goto B43; }
goto B39;
B45:
F1594::run(($l12 + 376) & 0xFFFFFFFF, $l10, $l11, $l22);
$l24 = $l16;
if (((namespace\__loadI328U($l12 + 376)))) { goto B43; }
F1594::run(($l12 + 344) & 0xFFFFFFFF, $l6, $l7, $l22);
$l24 = $l15;
if ((((namespace\__loadI328U($l12 + 344)) === 0))) { goto B39; }
goto B43;
B44:
F1594::run(($l12 + 440) & 0xFFFFFFFF, $l8, $l9, $l22);
$l24 = $l14;
if (((namespace\__loadI328U($l12 + 440)))) { goto B43; }
F1594::run(($l12 + 408) & 0xFFFFFFFF, $l6, $l7, $l22);
$l24 = $l13;
if ((((namespace\__loadI328U($l12 + 408)) === 0))) { goto B39; }
B43:
namespace\__storeI64($l21 + 16, (namespace\__loadI64($l24 + 16)));
namespace\__storeI64($l21 + 8, (namespace\__loadI64($l24 + 8)));
namespace\__storeI64($l21, (namespace\__loadI64($l24)));
B42:
namespace\__storeI328($l12 + 256, 1);
namespace\__storeI64($l12 + 151, (namespace\__loadI64($l19 + 23)));
namespace\__storeI64($l12 + 144, (namespace\__loadI64($l19 + 16)));
namespace\__storeI64($l12 + 136, (namespace\__loadI64($l19 + 8)));
namespace\__storeI64($l12 + 128, (namespace\__loadI64($l19)));
B41:
namespace\__storeI64($l12 + 304, (namespace\__loadI64($l18 + 16)));
namespace\__storeI64($l12 + 296, (namespace\__loadI64($l18 + 8)));
namespace\__storeI64($l12 + 288, (namespace\__loadI64($l18)));
$l22 = (F1592::run(($l12 + 472) & 0xFFFFFFFF, ($l12 + 288) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l12 + 304)) >= 1))) { goto B38; }
B40:
if (((($l22 & 1) === 0))) { goto B36; }
goto B30;
B39:
namespace\__storeI328($l12 + 256, 0);
goto B37;
B38:
namespace\f64(($l12 + 288) & 0xFFFFFFFF);
if (((($l22 & 1) === 0))) { goto B36; }
goto B30;
B37:
$l23 = (namespace\__loadI64((($l1 + 24) & 0xFFFFFFFF)));
$t92 = namespace\__loadI64((($l1 + 16) & 0xFFFFFFFF));
$l24 = (int)(($l23 < -6917529027641081856));
$l23 = namespace\__add64((($l24) ? (((($l23 >> 56) & 255)) & 31) : $t92), -5);
if ((((3 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B36; }
$t94 = ($l23 & 0xFFFFFFFF);
if ($t94 === 0) { goto B294; } elseif ($t94 === 1) { goto B36; } elseif ($t94 === 2) { goto B295; } elseif ($t94 === 3) { goto B296; } else { goto B294; }
B296:
$t95 = namespace\__loadI32($l22);
if ((((namespace\__loadI64((($l24) ? $l22 : $t95))) === 7308344291588534116))) { goto B293; }
goto B36;
B295:
$t98 = namespace\__loadI32($l22);
if (((namespace\f21(($l24) ? $l22 : $t98, 1057121, 7)))) { goto B36; }
goto B293;
B294:
$t101 = namespace\__loadI32($l22);
if (((namespace\f21(($l24) ? $l22 : $t101, 1058631, 5)))) { goto B36; }
B293:
if (((F1592::run(($l12 + 472) & 0xFFFFFFFF, $l5)) & 1)) { goto B30; }
B36:
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l1 = ($l1 + 112) & 0xFFFFFFFF;
continue 1;
}
B30:
$l19 = (namespace\__loadI32($l12 + 472));
$l2 = (namespace\__loadI64($l12 + 480));
F698::run(($l12 + 8) & 0xFFFFFFFF, (($l2 === 0)) ? 1299072 : $l19, $l2);
$l2 = (namespace\__loadI64($l12 + 24));
$l23 = (namespace\__loadI64($l12 + 16));
$l1 = (namespace\__loadI32($l12 + 12));
$l22 = (namespace\__loadI32($l12 + 8));
if ((((namespace\__loadI64($l12 + 488)) === 0))) { goto B339; }
namespace\f85($l19);
B339:
namespace\__storeI32($l0, $l22);
namespace\__storeI32($l0 + 4, $l1);
namespace\__storeI64($l0 + 8, $l23);
namespace\__storeI64($l0 + 16, $l2);
$__bloodpdfEngineG0 = ($l12 + 496) & 0xFFFFFFFF;
}
}
