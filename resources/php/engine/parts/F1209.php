<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1209 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0;
$l33 = 0.0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l5 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = (namespace\__loadI64($l1 + 2328));
$l7 = (namespace\__loadI32($l2 + 88));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B37; }
$l8 = (namespace\__loadI64($l1 + 1592));
$l9 = (namespace\__loadI32($l2 + 84));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B36; }
$l10 = ($l1 + 2192) & 0xFFFFFFFF;
$l11 = (namespace\__loadI32($l1 + 2320));
$l12 = ($l11 + ((($l7 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = (namespace\__loadF64($l12 + 64));
$l14 = (namespace\__loadF64($l12 + 48));
$l15 = (namespace\__loadF64($l12 + 80));
$l16 = (namespace\__loadF64($l12 + 32));
$l17 = (namespace\__loadI32($l1 + 1584));
$l12 = ($l17 + ((($l9 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l18 = 0;
$l19 = $l4 & 1;
if (($l19)) { goto B66; }
$t13 = namespace\__loadI32($l1 + 2840);
$l6 = (namespace\__loadI64($l1 + 2848));
$l18 = (F667::run($l2, $l17, $l8, (($l6 === 0)) ? 1299584 : $t13, $l6));
$l6 = (namespace\__loadI64($l1 + 2328));
$l11 = (namespace\__loadI32($l1 + 2320));
$l8 = (namespace\__loadI64($l1 + 1592));
$l17 = (namespace\__loadI32($l1 + 1584));
B66:
$l16 = $l13 + $l16;
$t20 = namespace\__loadI32($l1 + 2840);
$l20 = (namespace\__loadI64($l1 + 2848));
$l17 = (F438::run($l2, $l17, $l8, $l11, $l6, (($l20 === 0)) ? 1299584 : $t20, $l20));
$l21 = (namespace\__loadI328U($l12 + 3109));
$t24 = namespace\__loadI32($l1 + 2840);
$l8 = (namespace\__loadI64($l1 + 2848));
F446::run(($l5 + 80) & 0xFFFFFFFF, $l2, $l10, (($l8 === 0)) ? 1299584 : $t24, $l8);
$l22 = (namespace\__loadF64($l2));
$l23 = (namespace\__loadF64($l5 + 96));
$l24 = (namespace\__loadF64($l5 + 80));
if (($l19)) { goto B102; }
$l11 = (namespace\__loadI328U($l12 + 3106));
if (((((F452::run($l11)) & 1) === 0))) { goto B105; }
F631::run($l1, $l11);
B105:
if (((((int)(($l16 > (0.0)))) === 0))) { goto B113; }
$t34 = namespace\f440($l1);
if (((((int)(($l16 > $t34))) === 0))) { goto B113; }
if (((namespace\__loadI328U($l1 + 3494)) & 1)) { goto B113; }
F453::run($l1);
B113:
$t38 = namespace\__loadI32($l1 + 3448);
$t39 = F443::run($l1);
$t40 = namespace\__loadF64($l1 + 3368);
F445::run($l1, $l2, $t38, $l3, $t39 + $t40);
B102:
$l11 = (namespace\__loadI32($l1 + 3448));
$l25 = (namespace\__loadF64($l1 + 3368));
$t43 = F443::run($l1);
F444::run($l1, $l2, $l11, $l25 + $t43);
if (((($l4 & 1) === 0))) { goto B136; }
$l26 = (namespace\__loadF64($l1 + 3408));
$l27 = (namespace\__loadF64($l1 + 3400));
$l28 = (namespace\__loadI32($l1 + 3456));
$l29 = 0;
goto B135;
B136:
if (((namespace\__loadI328U($l12 + 3060)))) { goto B150; }
if (((F164::run($l12)) & 1)) { goto B150; }
if (((namespace\__loadI328U($l12 + 3070)))) { goto B150; }
if ((((namespace\__loadI328U($l12 + 3071)) !== 1))) { goto B149; }
B150:
$l10 = ($l1 + 3408) & 0xFFFFFFFF;
$l19 = ($l1 + 3400) & 0xFFFFFFFF;
$l30 = ($l1 + 3456) & 0xFFFFFFFF;
$l26 = (namespace\__loadF64($l1 + 3408));
$l27 = (namespace\__loadF64($l1 + 3400));
$l28 = (namespace\__loadI32($l1 + 3456));
goto B148;
B149:
$l26 = (namespace\__loadF64($l1 + 3408));
$l27 = (namespace\__loadF64($l1 + 3400));
$l28 = (namespace\__loadI32($l1 + 3456));
$l29 = 0;
if ((((namespace\__loadI328U($l12 + 3072)) !== 1))) { goto B135; }
$l10 = ($l1 + 3408) & 0xFFFFFFFF;
$l19 = ($l1 + 3400) & 0xFFFFFFFF;
$l30 = ($l1 + 3456) & 0xFFFFFFFF;
B148:
namespace\__storeI32($l30, $l11);
namespace\__storeF64($l19, $l13 + $l25);
$t64 = namespace\__loadF64($l2 + 8);
namespace\__storeF64($l10, $l13 + $t64);
$l29 = 1;
B135:
$l8 = (namespace\__loadI64($l1 + 2872));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B35; }
$l10 = (namespace\__loadI32($l1 + 2864));
$l20 = (namespace\__loadI64((($l10 + ((($l11 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 600));
$l17 = $l18 | $l17;
if (((($l17 & 1) === 0))) { goto B204; }
F670::run(($l5 + 56) & 0xFFFFFFFF, $l10, $l8, $l11);
goto B203;
B204:
namespace\__zero24($l5 + 56);
B203:
$l13 = (namespace\__loadF64($l1 + 3384));
$l31 = (namespace\__loadF64($l1 + 3376));
$l10 = 0;
$t72 = namespace\__loadI328U($l1 + 3500);
if ((((($l17 & $t72) & 1) === 0))) { goto B220; }
if (((namespace\__loadI32($l1 + 3472)))) { goto B220; }
$t76 = namespace\__loadI32($l1 + 1584);
$t77 = namespace\__loadI64($l1 + 1592);
$t78 = namespace\__loadI32($l1 + 2840);
$l8 = (namespace\__loadI64($l1 + 2848));
$l10 = (F669::run($l2, $t76, $t77, (($l8 === 0)) ? 1299584 : $t78, $l8)) ^ 1;
B220:
$l32 = $l17 & ($l10 ^ 1);
if (((($l32 & 1) === 0))) { goto B235; }
$l19 = ((namespace\__loadI32($l1 + 3472)) + 1) & 0xFFFFFFFF;
if ((($l19 === 0))) { goto B34; }
namespace\__storeI32($l1 + 3472, $l19);
B235:
$l33 = 0.0;
$l19 = (namespace\__loadI32($l2 + 92));
if ((($l19 === 4294967295))) { goto B246; }
$t86 = namespace\__loadI64($l1 + 2848);
if ((!(($l19 ^ \PHP_INT_MIN) < ($t86 ^ \PHP_INT_MIN)))) { goto B246; }
$l33 = (namespace\__loadF64((((namespace\__loadI32($l1 + 2840)) + ((($l19 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 632));
B246:
$l14 = $l15 + $l14;
$l18 = $l18 & 1;
$l30 = (int)(((namespace\__loadI328U((($l12 + 1488) & 0xFFFFFFFF))) === 0));
$l34 = (namespace\__loadI328U($l2 + 107));
$l35 = (namespace\__loadI32($l2 + 96));
$l36 = (namespace\__loadI328U($l2 + 106));
if (((($l10 & 1) === 0))) { goto B268; }
$l12 = 0;
$l6 = 0;
$l8 = (namespace\__loadI64($l5 + 64));
if ((($l8 === 0))) { goto B273; }
namespace\f73(($l5 + 8) & 0xFFFFFFFF, 0, 0, 0, 8, $l8, 0, 3297096485);
$l12 = (namespace\__loadI32($l5 + 8));
$l6 = (namespace\__loadI64($l5 + 24));
B273:
namespace\__store24($l5 + 32, $l6, 0, $l12);
$l12 = (namespace\__loadI32($l5 + 56));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B290; }
$l6 = (namespace\__loadI64($l12));
namespace\__storeI64((namespace\f69(($l5 + 32) & 0xFFFFFFFF, 8, 3297096485)), $l6);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l12 = ($l12 + 8) & 0xFFFFFFFF;
continue 1;
}
B290:
$l12 = (namespace\f249(($l1 + 3224) & 0xFFFFFFFF, 248, 3297096485));
namespace\__storeI64($l12 + 32, 0);
namespace\__storeI64($l12 + 40, 0);
namespace\__storeI64($l12 + 48, 0);
namespace\__storeI328($l12 + 107, $l34);
namespace\__storeI328($l12 + 106, $l36);
namespace\__storeI3216($l12 + 104, 0);
namespace\__storeI64($l12 + 96, 4294967295);
namespace\__storeI32($l12 + 92, $l19);
namespace\__storeI32($l12 + 88, $l7);
namespace\__storeI32($l12 + 84, $l9);
namespace\__storeI32($l12 + 80, 0);
namespace\__storeI64($l12 + 72, -4167731427214848790);
namespace\__storeI64($l12 + 64, 0);
namespace\__storeI64($l12 + 56, -4167731427214848790);
namespace\__storeI64($l12 + 24, (namespace\__loadI64($l2 + 24)));
namespace\__storeI64($l12 + 16, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l12 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l12, (namespace\__loadI64($l2)));
namespace\__storeF64($l12 + 168, $l3);
namespace\__storeI32($l12 + 232, $l11);
namespace\__storeF64($l12 + 176, $l25);
namespace\__storeI64($l12 + 184, $l20);
namespace\__storeI64($l12 + 136, (namespace\__loadI64($l5 + 104)));
namespace\__storeI64($l12 + 128, (namespace\__loadI64($l5 + 96)));
namespace\__storeI64($l12 + 120, (namespace\__loadI64($l5 + 88)));
namespace\__storeI64($l12 + 112, (namespace\__loadI64($l5 + 80)));
namespace\__storeI64($l12 + 144, (namespace\__loadI64($l5 + 32)));
namespace\__storeI64($l12 + 152, (namespace\__loadI64($l5 + 40)));
namespace\__storeI64($l12 + 160, (namespace\__loadI64($l5 + 48)));
namespace\__storeI328($l12 + 241, $l21);
namespace\__storeI328($l12 + 240, $l18);
namespace\__storeF64($l12 + 200, $l14);
namespace\__storeF64($l12 + 192, $l16);
namespace\__storeF64($l12 + 208, $l33);
namespace\__storeI328($l12 + 242, $l30);
namespace\__storeF64($l12 + 216, $l31);
namespace\__storeF64($l12 + 224, $l13);
namespace\__storeI32($l12 + 236, 0);
$t115 = namespace\__loadI64($l1 + 3232);
namespace\__storeI64($l1 + 3232, (\is_int($v64 = $t115 + 1) ? $v64 : namespace\__add64($t115, 1)));
B268:
$l12 = $l4 ^ 1;
if (((($l21 & 1) === 0))) { goto B359; }
namespace\__storeF64($l1 + 3384, $l14 + $l13);
namespace\__storeF64($l1 + 3376, $l16 + $l31);
B359:
if ((((($l17 | $l12) & 1) === 0))) { goto B365; }
$t118 = namespace\__loadF64($l1 + 3368);
namespace\__storeF64($l1 + 3368, $l16 + $t118);
if (((((int)(($l16 > (0.0)))) === 0))) { goto B365; }
namespace\__storeI328($l1 + 3494, 0);
B365:
if ((((namespace\__loadI3216U($l2 + 104)) === 0))) { goto B374; }
F671::run($l1, $l2, $l3, $l25, $l16);
B374:
$l4 = 1;
if ((($l17 | $l21) & 1)) { goto B381; }
$t123 = namespace\__loadI328U($l1 + 3492);
$l4 = $l12 & $t123;
B381:
namespace\__zero24($l0 + 136);
namespace\__storeI64($l0 + 32, 0);
namespace\__storeI64($l0 + 40, 0);
namespace\__storeI64($l0 + 48, 0);
namespace\__storeF64($l0 + 176, $l23);
namespace\__storeF64($l0 + 160, $l3);
namespace\__storeI328($l0 + 107, $l34);
namespace\__storeI328($l0 + 106, $l36);
namespace\__storeI3216($l0 + 104, 0);
namespace\__storeI32($l0 + 100, 0);
namespace\__storeI32($l0 + 96, $l35);
namespace\__storeI32($l0 + 92, $l19);
namespace\__storeI32($l0 + 88, $l7);
namespace\__storeI32($l0 + 84, $l9);
namespace\__storeI32($l0 + 80, 0);
namespace\__storeI64($l0 + 72, -4167731427214848790);
namespace\__storeI64($l0 + 64, 0);
namespace\__storeI64($l0 + 56, -4167731427214848790);
namespace\__storeI64($l0, (namespace\__loadI64($l2)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l2 + 24)));
namespace\__storeI328($l0 + 264, $l4 & 1);
namespace\__storeF64($l0 + 168, $l24 - $l22);
namespace\__storeI64($l0 + 192, $l20);
namespace\__storeF64($l0 + 184, $l25);
namespace\__storeI32($l0 + 256, $l11);
namespace\__storeI328($l0 + 266, $l21);
namespace\__storeI328($l0 + 265, $l18);
namespace\__storeF64($l0 + 208, $l14);
namespace\__storeF64($l0 + 200, $l16);
namespace\__storeI328($l0 + 267, $l30);
namespace\__storeF64($l0 + 216, $l33);
namespace\__storeI328($l0 + 271, $l29);
namespace\__storeI328($l0 + 270, $l32 & 1);
namespace\__storeI328($l0 + 269, $l10 & 1);
namespace\__storeF64($l0 + 232, $l13);
namespace\__storeF64($l0 + 224, $l31);
namespace\__storeI328($l0 + 268, $l17 & 1);
namespace\__storeI64($l0 + 128, (namespace\__loadI64($l5 + 72)));
namespace\__storeI64($l0 + 120, (namespace\__loadI64($l5 + 64)));
namespace\__storeI64($l0 + 112, (namespace\__loadI64($l5 + 56)));
namespace\__storeF64($l0 + 240, $l27);
namespace\__storeI32($l0 + 260, $l28);
namespace\__storeF64($l0 + 248, $l26);
$__bloodpdfEngineG0 = ($l5 + 112) & 0xFFFFFFFF;
return;
B37:
namespace\f48(1648548242, 1);
namespace\__trap();
B36:
namespace\f48(1648548242, 9);
namespace\__trap();
B35:
namespace\f48(1648548242, 195);
namespace\__trap();
B34:
namespace\f45(1648548242, 245);
namespace\__trap();
}
}
