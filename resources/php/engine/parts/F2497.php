<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2497 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l4 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
$l6 = 0;
if ((($l2 === 0))) { goto B40; }
namespace\f78(($l4 + 112) & 0xFFFFFFFF, 0, 0, 0, 152, $l2, 0, 3030358589);
$l5 = (namespace\__loadI32($l4 + 112));
$l6 = (namespace\__loadI64($l4 + 128));
B40:
namespace\__store24($l4 + 136, $l6, 0, $l5);
$l7 = -$l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B54; }
$l8 = (namespace\__loadF64((($l1 + 56) & 0xFFFFFFFF)));
$l9 = (namespace\__loadF64((($l1 + 48) & 0xFFFFFFFF)));
$l10 = (namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF)));
$l11 = (namespace\__loadF64($l1));
if (((namespace\__loadI328U((($l1 + 64) & 0xFFFFFFFF))) & 1)) { goto B69; }
F2498::run(($l4 + 96) & 0xFFFFFFFF, $l9 - $l11, $l8 - $l10);
$l12 = (namespace\__loadF64($l4 + 104));
$l13 = (namespace\__loadF64($l4 + 96));
if ((($l13 != (0.0)))) { goto B76; }
if ((($l12 == (0.0)))) { goto B67; }
B76:
$l14 = ($l3 * $l13) * (15.625);
$l15 = $l8 + $l14;
$l16 = ($l12 * $l7) * (15.625);
$l17 = $l9 + $l16;
$l18 = $l10 + $l14;
$l19 = $l11 + $l16;
$l20 = 0;
$l21 = 0.0;
$l22 = $l16;
$l23 = $l12;
$l24 = $l13;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = $l14;
goto B68;
B69:
$l29 = (namespace\__loadF64((($l1 + 40) & 0xFFFFFFFF)));
$l30 = (namespace\__loadF64((($l1 + 32) & 0xFFFFFFFF)));
$l31 = (namespace\__loadF64((($l1 + 16) & 0xFFFFFFFF)));
$l14 = $l31 - $l11;
$l32 = (namespace\__loadF64((($l1 + 24) & 0xFFFFFFFF)));
$l16 = $l32 - $l10;
F2498::run(($l4 + 80) & 0xFFFFFFFF, $l14, $l16);
$l23 = (namespace\__loadF64($l4 + 88));
$l24 = (namespace\__loadF64($l4 + 80));
if ((($l24 != (0.0)))) { goto B114; }
if ((($l23 != (0.0)))) { goto B114; }
F2498::run(($l4 + 64) & 0xFFFFFFFF, $l30 - $l11, $l29 - $l10);
$l23 = (namespace\__loadF64($l4 + 72));
$l24 = (namespace\__loadF64($l4 + 64));
B114:
if ((($l24 != (0.0)))) { goto B127; }
if ((($l23 != (0.0)))) { goto B127; }
F2498::run(($l4 + 48) & 0xFFFFFFFF, $l9 - $l11, $l8 - $l10);
$l23 = (namespace\__loadF64($l4 + 56));
$l24 = (namespace\__loadF64($l4 + 48));
B127:
$l22 = $l9 - $l30;
$l28 = $l8 - $l29;
F2498::run(($l4 + 32) & 0xFFFFFFFF, $l22, $l28);
$l12 = (namespace\__loadF64($l4 + 40));
$l13 = (namespace\__loadF64($l4 + 32));
if ((($l13 != (0.0)))) { goto B143; }
if ((($l12 != (0.0)))) { goto B143; }
F2498::run(($l4 + 16) & 0xFFFFFFFF, $l9 - $l31, $l8 - $l32);
$l12 = (namespace\__loadF64($l4 + 24));
$l13 = (namespace\__loadF64($l4 + 16));
B143:
F2498::run($l4, (($l14 * (0.75)) + (($l30 - $l31) * (1.5))) + ($l22 * (0.75)), (($l16 * (0.75)) + (($l29 - $l32) * (1.5))) + ($l28 * (0.75)));
$l5 = ((int)(($l13 == (0.0)))) & ((int)(($l12 == (0.0))));
$l13 = ($l5) ? $l24 : $l13;
$l28 = ($l3 * $l13) * (15.625);
$l14 = (namespace\__loadF64($l4));
$t35 = namespace\__loadF64($l4 + 8);
$t36 = $l14;
$t37 = (int)(($l14 == (0.0)));
$l14 = $t35;
$l20 = $t37 & ((int)(($l14 == (0.0))));
$l33 = ($l3 * (($l20) ? $l24 : $t36)) * (15.625);
$l21 = $l29 + (($l28 + $l33) * (0.5));
$l12 = ($l5) ? $l23 : $l12;
$l16 = ($l12 * $l7) * (15.625);
$l34 = ((($l20) ? $l23 : $l14) * $l7) * (15.625);
$l25 = $l30 + (($l16 + $l34) * (0.5));
$l15 = $l8 + $l28;
$l17 = $l9 + $l16;
$l14 = ($l3 * $l24) * (15.625);
$l26 = $l32 + (($l14 + $l33) * (0.5));
$l22 = ($l23 * $l7) * (15.625);
$l27 = $l31 + (($l22 + $l34) * (0.5));
$l18 = $l10 + $l14;
$l19 = $l11 + $l22;
$l20 = 1;
$l35 = ($l23 * $l13) - ($l24 * $l12);
if (((((int)(((\abs($l35)) > (0.02)))) === 0))) { goto B68; }
$l32 = namespace\__fdiv((((((((($l10 * (0.125)) + ($l32 * (0.375))) + ($l29 * (0.375))) + ($l8 * (0.125))) + $l33) * (8.0)) - ($l18 * (4.0))) - ($l15 * (4.0))), (3.0));
$l30 = namespace\__fdiv((((((((($l11 * (0.125)) + ($l31 * (0.375))) + ($l30 * (0.375))) + ($l9 * (0.125))) + $l34) * (8.0)) - ($l19 * (4.0))) - ($l17 * (4.0))), (3.0));
$l29 = namespace\__fdiv((($l13 * $l32) - ($l12 * $l30)), $l35);
$l11 = $l9 - $l11;
$l10 = $l8 - $l10;
$l31 = (sqrt((($l11 * $l11) + ($l10 * $l10)))) + (1.0);
$l10 = $l31 * (-0.5);
if (((((int)(($l29 >= $l10))) === 0))) { goto B68; }
$l11 = namespace\__fdiv((($l24 * $l32) - ($l23 * $l30)), $l35);
if (((((int)(($l11 >= $l10))) === 0))) { goto B68; }
$l10 = $l31 * (3.0);
if (((((int)(((\abs($l29)) < $l10))) === 0))) { goto B68; }
if (((((int)(((\abs($l11)) < $l10))) === 0))) { goto B68; }
$l21 = $l15 - ($l12 * $l11);
$l25 = $l17 - ($l13 * $l11);
$l26 = $l18 + ($l23 * $l29);
$l27 = $l19 + ($l24 * $l29);
B68:
$l5 = (namespace\f74(($l4 + 136) & 0xFFFFFFFF, 152, 3030358589));
namespace\__storeI328($l5 + 144, $l20);
namespace\__storeF64($l5 + 136, $l8);
namespace\__storeF64($l5 + 128, $l9);
namespace\__storeF64($l5 + 120, $l28);
namespace\__storeF64($l5 + 112, $l16);
namespace\__storeF64($l5 + 104, $l14);
namespace\__storeF64($l5 + 96, $l22);
namespace\__storeF64($l5 + 88, $l12);
namespace\__storeF64($l5 + 80, $l13);
namespace\__storeF64($l5 + 72, $l23);
namespace\__storeF64($l5 + 64, $l24);
namespace\__storeF64($l5 + 56, $l15);
namespace\__storeF64($l5 + 48, $l17);
namespace\__storeF64($l5 + 40, $l21);
namespace\__storeF64($l5 + 32, $l25);
namespace\__storeF64($l5 + 24, $l26);
namespace\__storeF64($l5 + 16, $l27);
namespace\__storeF64($l5 + 8, $l18);
namespace\__storeF64($l5, $l19);
B67:
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l1 = ($l1 + 72) & 0xFFFFFFFF;
continue 1;
}
B54:
$l2 = 0;
$l6 = (namespace\__loadI64($l4 + 144));
if ((($l6 !== 0))) { goto B236; }
if ((((namespace\__loadI64($l4 + 152)) === 0))) { goto B235; }
namespace\f85((namespace\__loadI6432U($l4 + 136)));
goto B235;
B236:
$l36 = (namespace\__loadI32($l4 + 136));
$t50 = namespace\__loadF64($l36);
$t51 = namespace\__loadF64($l36 + 8);
F1444::run($l0, $t50, $t51, 1244352);
$l1 = 1;
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l2))) { goto B260; }
$l5 = ($l36 + $l20) & 0xFFFFFFFF;
$l14 = (namespace\__loadF64((($l5 + 136) & 0xFFFFFFFF)));
$l16 = (namespace\__loadF64((($l5 + 128) & 0xFFFFFFFF)));
$l12 = (namespace\__loadF64((($l5 + 120) & 0xFFFFFFFF)));
$l13 = (namespace\__loadF64((($l5 + 112) & 0xFFFFFFFF)));
$l10 = (namespace\__loadF64((($l5 + 88) & 0xFFFFFFFF)));
$l11 = (namespace\__loadF64((($l5 + 80) & 0xFFFFFFFF)));
$l23 = (namespace\__loadF64((($l5 + 56) & 0xFFFFFFFF)));
$l24 = (namespace\__loadF64((($l5 + 48) & 0xFFFFFFFF)));
$l37 = 1244184;
if (((((namespace\__loadI328U((($l5 + 144) & 0xFFFFFFFF))) & 1) === 0))) { goto B281; }
$l8 = (namespace\__loadF64((($l5 + 32) & 0xFFFFFFFF)));
$l9 = (namespace\__loadF64((($l5 + 40) & 0xFFFFFFFF)));
$t65 = namespace\__loadF64((($l5 + 16) & 0xFFFFFFFF));
$t66 = namespace\__loadF64((($l5 + 24) & 0xFFFFFFFF));
F1444::run($l0, $t65, $t66, 1244232);
F1444::run($l0, $l8, $l9, 1244232);
$l37 = 1244280;
B281:
F1444::run($l0, $l24, $l23, $l37);
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l5 = ($l36 + (namespace\__mul32((((($l2 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l1 : 0), 152))) & 0xFFFFFFFF;
$l8 = (namespace\__loadF64($l5 + 8));
$l9 = (namespace\__loadF64($l5));
$t69 = namespace\__loadF64($l5 + 72);
$t70 = namespace\__loadF64($l5 + 64);
$l10 = ($l11 * $t69) - ($l10 * $t70);
$l37 = (int)(($l10 < (-0.0001)));
$l38 = (int)(($l10 > (0.0001)));
$l39 = (int)(($l3 > (0.0)));
if ((((($l39) ? $l37 : $l38) !== 1))) { goto B259; }
$l23 = (namespace\__loadF64($l5 + 96));
$l24 = (namespace\__loadF64($l5 + 104));
$l10 = (($l13 * $l23) + (244.140625)) + ($l12 * $l24);
if (((((int)(($l10 > (0.0001)))) === 0))) { goto B258; }
$l10 = namespace\__fdiv((244.140625), $l10);
$l23 = ($l13 + $l23) * $l10;
$l24 = ($l12 + $l24) * $l10;
if (((((int)(((($l23 * $l23) + ($l24 * $l24)) <= (3906.25)))) === 0))) { goto B258; }
F1444::run($l0, $l16 + $l23, $l14 + $l24, 1244184);
goto B258;
B260:
if ((((namespace\__loadI64($l4 + 152)) === 0))) { goto B325; }
namespace\f85($l36);
B325:
namespace\f98($l0, 1094152, 2);
goto B235;
B259:
if ((($l39) ? $l38 : $l37)) { goto B334; }
$l24 = $l9 - $l24;
$l23 = $l8 - $l23;
if (((((int)(((($l24 * $l24) + ($l23 * $l23)) > (0.01)))) === 0))) { goto B257; }
goto B258;
B334:
F1444::run($l0, $l16, $l14, 1244184);
B258:
F1444::run($l0, $l9, $l8, 1244184);
B257:
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l20 = ($l20 + 152) & 0xFFFFFFFF;
continue 1;
}
B235:
$__bloodpdfEngineG0 = ($l4 + 160) & 0xFFFFFFFF;
}
}
