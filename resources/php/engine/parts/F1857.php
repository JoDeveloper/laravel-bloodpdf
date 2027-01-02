<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1857 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0;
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
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0.0;
$l37 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
namespace\__zero24($l2 + 72);
$l4 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l5 = (int)(($l4 < -6917529027641081856));
$l4 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t1;
$t2 = namespace\__loadI32($l1);
$l6 = ($l5) ? $l1 : $t2;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = $l14;
$l16 = $l13;
if ((!(($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B63; }
$l3 = (F1901::run($l1, $l3));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B63; }
$l5 = (namespace\__loadI328U((($l6 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((((((($l5 & 223) + 4294967231) & 0xFFFFFFFF) & 255) > 25))) { goto B71; }
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
goto B70;
B71:
$l5 = $l7;
if (((($l7 & 255) === 0))) { goto B63; }
B70:
if (((($l5 & 223) !== 90))) { goto B83; }
F1472::run(($l2 + 72) & 0xFFFFFFFF);
$l7 = 0;
goto B62;
B83:
$l7 = ($l5 | 32) & 255;
if ((($l7 === 109))) { goto B101; }
if ((($l7 === 108))) { goto B100; }
if ((($l7 === 104))) { goto B97; }
$l17 = $l5 & 255;
$t13 = ($l17 + 4294967215) & 0xFFFFFFFF;
if ($t13 === 0) { goto B93; } elseif ($t13 === 1) { goto B98; } elseif ($t13 === 2) { goto B95; } elseif ($t13 === 3) { goto B93; } elseif ($t13 === 4) { goto B98; } elseif ($t13 === 5) { goto B96; } else { goto B99; }
B101:
F1902::run(($l2 + 48) & 0xFFFFFFFF, $l1, $l3);
if ((((namespace\__loadI328U($l2 + 48)) !== 1))) { goto B63; }
$l13 = (namespace\__loadF64($l2 + 56));
$t17 = namespace\__loadI64($l2 + 64);
F1902::run(($l2 + 48) & 0xFFFFFFFF, $l1, $t17);
if ((((namespace\__loadI328U($l2 + 48)) !== 1))) { goto B63; }
$l3 = (namespace\__loadI64($l2 + 64));
$l7 = (int)((($l5 & 255) === 109));
$l12 = ($l7) ? ($l15 + $l13) : $l13;
$l13 = (namespace\__loadF64($l2 + 56));
$l11 = ($l7) ? ($l16 + $l13) : $l13;
F1470::run(($l2 + 72) & 0xFFFFFFFF, $l12, $l11);
$l7 = ($l7) ? 108 : 76;
goto B62;
B100:
F1902::run(($l2 + 48) & 0xFFFFFFFF, $l1, $l3);
if ((((namespace\__loadI328U($l2 + 48)) !== 1))) { goto B63; }
$l13 = (namespace\__loadF64($l2 + 56));
$t25 = namespace\__loadI64($l2 + 64);
F1902::run(($l2 + 48) & 0xFFFFFFFF, $l1, $t25);
if ((((namespace\__loadI328U($l2 + 48)) !== 1))) { goto B63; }
$l3 = (namespace\__loadI64($l2 + 64));
$l7 = (int)((($l5 & 255) === 108));
$l14 = ($l7) ? ($l15 + $l13) : $l13;
$l13 = (namespace\__loadF64($l2 + 56));
$l13 = ($l7) ? ($l16 + $l13) : $l13;
F1471::run(($l2 + 72) & 0xFFFFFFFF, $l14, $l13);
goto B90;
B99:
$l18 = 1;
$t30 = ($l17 + 4294967183) & 0xFFFFFFFF;
if ($t30 === 0) { goto B92; } elseif ($t30 === 1) { goto B98; } elseif ($t30 === 2) { goto B94; } elseif ($t30 === 3) { goto B92; } elseif ($t30 === 4) { goto B98; } elseif ($t30 === 5) { goto B96; } else { goto B157; }
B157:
if ((($l17 === 67))) { goto B95; }
if ((($l17 === 99))) { goto B94; }
B98:
if ((($l7 !== 97))) { goto B63; }
F1902::run(($l2 + 48) & 0xFFFFFFFF, $l1, $l3);
if ((((namespace\__loadI328U($l2 + 48)) !== 1))) { goto B63; }
$l19 = (namespace\__loadF64($l2 + 56));
$t37 = namespace\__loadI64($l2 + 64);
F1902::run(($l2 + 48) & 0xFFFFFFFF, $l1, $t37);
if ((((namespace\__loadI328U($l2 + 48)) !== 1))) { goto B63; }
$l20 = (namespace\__loadF64($l2 + 56));
$t41 = namespace\__loadI64($l2 + 64);
F1902::run(($l2 + 48) & 0xFFFFFFFF, $l1, $t41);
if ((((namespace\__loadI328U($l2 + 48)) !== 1))) { goto B63; }
$l21 = (namespace\__loadF64($l2 + 56));
$t45 = namespace\__loadI64($l2 + 64);
F1903::run(($l2 + 48) & 0xFFFFFFFF, $l1, $t45);
if ((((namespace\__loadI328U($l2 + 48)) !== 1))) { goto B63; }
$l22 = (namespace\__loadI328U($l2 + 56));
$t49 = namespace\__loadI64($l2 + 64);
F1903::run(($l2 + 48) & 0xFFFFFFFF, $l1, $t49);
if ((((namespace\__loadI328U($l2 + 48)) !== 1))) { goto B63; }
$l18 = (namespace\__loadI328U($l2 + 56));
$t53 = namespace\__loadI64($l2 + 64);
F1902::run(($l2 + 48) & 0xFFFFFFFF, $l1, $t53);
if ((((namespace\__loadI328U($l2 + 48)) !== 1))) { goto B63; }
$l14 = (namespace\__loadF64($l2 + 56));
$t57 = namespace\__loadI64($l2 + 64);
F1902::run(($l2 + 48) & 0xFFFFFFFF, $l1, $t57);
if ((((namespace\__loadI328U($l2 + 48)) === 1))) { goto B91; }
goto B63;
B97:
F1902::run(($l2 + 48) & 0xFFFFFFFF, $l1, $l3);
if ((((namespace\__loadI328U($l2 + 48)) !== 1))) { goto B63; }
$l3 = (namespace\__loadI64($l2 + 64));
$l13 = (namespace\__loadF64($l2 + 56));
$l14 = ((($l5 & 255) === 104)) ? ($l15 + $l13) : $l13;
F1471::run(($l2 + 72) & 0xFFFFFFFF, $l14, $l16);
$l7 = $l5;
$l8 = $l5;
$l13 = $l16;
continue 1;
B96:
F1902::run(($l2 + 48) & 0xFFFFFFFF, $l1, $l3);
if ((((namespace\__loadI328U($l2 + 48)) !== 1))) { goto B63; }
$l3 = (namespace\__loadI64($l2 + 64));
$l13 = (namespace\__loadF64($l2 + 56));
$l13 = (($l17 === 118)) ? ($l16 + $l13) : $l13;
F1471::run(($l2 + 72) & 0xFFFFFFFF, $l15, $l13);
$l7 = $l5;
$l8 = $l5;
$l14 = $l15;
continue 1;
B95:
$l18 = 0;
B94:
if ((($l7 === 99))) { goto B249; }
$l7 = (($l8 + 4294967229) & 0xFFFFFFFF) & 207;
$l23 = ($l7) ? $l16 : (($l16 + $l16) - $l9);
$l19 = ($l7) ? $l15 : (($l15 + $l15) - $l10);
goto B248;
B249:
F1902::run(($l2 + 48) & 0xFFFFFFFF, $l1, $l3);
if ((((namespace\__loadI328U($l2 + 48)) !== 1))) { goto B63; }
$l13 = (namespace\__loadF64($l2 + 56));
$t72 = namespace\__loadI64($l2 + 64);
F1902::run(($l2 + 48) & 0xFFFFFFFF, $l1, $t72);
if ((((namespace\__loadI328U($l2 + 48)) !== 1))) { goto B63; }
$l3 = (namespace\__loadI64($l2 + 64));
$l14 = (namespace\__loadF64($l2 + 56));
$l23 = ($l18) ? ($l16 + $l14) : $l14;
$l19 = ($l18) ? ($l15 + $l13) : $l13;
B248:
F1902::run(($l2 + 48) & 0xFFFFFFFF, $l1, $l3);
if ((((namespace\__loadI328U($l2 + 48)) !== 1))) { goto B63; }
$l13 = (namespace\__loadF64($l2 + 56));
$t80 = namespace\__loadI64($l2 + 64);
F1902::run(($l2 + 48) & 0xFFFFFFFF, $l1, $t80);
if ((((namespace\__loadI328U($l2 + 48)) !== 1))) { goto B63; }
$l14 = (namespace\__loadF64($l2 + 56));
$t84 = namespace\__loadI64($l2 + 64);
F1902::run(($l2 + 48) & 0xFFFFFFFF, $l1, $t84);
if ((((namespace\__loadI328U($l2 + 48)) !== 1))) { goto B63; }
$l21 = (namespace\__loadF64($l2 + 56));
$t88 = namespace\__loadI64($l2 + 64);
F1902::run(($l2 + 48) & 0xFFFFFFFF, $l1, $t88);
if ((((namespace\__loadI328U($l2 + 48)) !== 1))) { goto B63; }
$l3 = (namespace\__loadI64($l2 + 64));
$l10 = ($l18) ? ($l15 + $l13) : $l13;
$l9 = ($l18) ? ($l16 + $l14) : $l14;
$l14 = ($l18) ? ($l15 + $l21) : $l21;
$l13 = (namespace\__loadF64($l2 + 56));
$l13 = ($l18) ? ($l16 + $l13) : $l13;
F1859::run(($l2 + 72) & 0xFFFFFFFF, $l19, $l23, $l10, $l9, $l14, $l13);
goto B90;
B93:
$l18 = 0;
B92:
if ((($l7 === 113))) { goto B315; }
$l21 = $l16;
$l23 = $l15;
$l7 = $l8 & 255;
$t94 = ($l7 + 4294967215) & 0xFFFFFFFF;
if ($t94 === 0) { goto B314; } elseif ($t94 === 1) { goto B313; } elseif ($t94 === 2) { goto B313; } elseif ($t94 === 3) { goto B314; } else { goto B320; }
B320:
$l21 = $l16;
$l23 = $l15;
$t95 = ($l7 + 4294967183) & 0xFFFFFFFF;
if ($t95 === 0) { goto B314; } elseif ($t95 === 1) { goto B313; } elseif ($t95 === 2) { goto B313; } elseif ($t95 === 3) { goto B314; } else { goto B313; }
B315:
F1902::run(($l2 + 48) & 0xFFFFFFFF, $l1, $l3);
if ((((namespace\__loadI328U($l2 + 48)) !== 1))) { goto B63; }
$l13 = (namespace\__loadF64($l2 + 56));
$t99 = namespace\__loadI64($l2 + 64);
F1902::run(($l2 + 48) & 0xFFFFFFFF, $l1, $t99);
if ((((namespace\__loadI328U($l2 + 48)) !== 1))) { goto B63; }
$l3 = (namespace\__loadI64($l2 + 64));
$l14 = (namespace\__loadF64($l2 + 56));
$l21 = ($l18) ? ($l16 + $l14) : $l14;
$l23 = ($l18) ? ($l15 + $l13) : $l13;
goto B313;
B314:
$l21 = ($l16 + $l16) - $l9;
$l23 = ($l15 + $l15) - $l10;
B313:
F1902::run(($l2 + 48) & 0xFFFFFFFF, $l1, $l3);
if ((((namespace\__loadI328U($l2 + 48)) !== 1))) { goto B63; }
$l13 = (namespace\__loadF64($l2 + 56));
$t107 = namespace\__loadI64($l2 + 64);
F1902::run(($l2 + 48) & 0xFFFFFFFF, $l1, $t107);
if ((((namespace\__loadI328U($l2 + 48)) !== 1))) { goto B63; }
$l3 = (namespace\__loadI64($l2 + 64));
$l14 = ($l18) ? ($l15 + $l13) : $l13;
$l13 = (namespace\__loadF64($l2 + 56));
$l13 = ($l18) ? ($l16 + $l13) : $l13;
F1859::run(($l2 + 72) & 0xFFFFFFFF, $l15 + (($l23 - $l15) * (0.6666666666666666)), $l16 + (($l21 - $l16) * (0.6666666666666666)), $l14 + (($l23 - $l14) * (0.6666666666666666)), $l13 + (($l21 - $l13) * (0.6666666666666666)), $l14, $l13);
$l7 = $l5;
$l8 = $l5;
$l9 = $l21;
$l10 = $l23;
continue 1;
B91:
$l3 = (namespace\__loadI64($l2 + 64));
$l13 = (namespace\__loadF64($l2 + 56));
$l7 = (int)(($l17 === 97));
$l13 = ($l7) ? ($l16 + $l13) : $l13;
$l14 = ($l7) ? ($l15 + $l14) : $l14;
$l23 = $l15 - $l14;
if (((((int)(((\abs($l23)) < (1.0E-9)))) === 0))) { goto B382; }
$l7 = $l5;
$l8 = $l5;
if ((((\abs(($l16 - $l13))) < (1.0E-9)))) { continue 1; }
B382:
$l24 = \abs($l19);
if ((($l24 < (1.0E-9)))) { goto B392; }
$l25 = \abs($l20);
if ((($l25 < (1.0E-9)))) { goto B392; }
$l21 = (F22::run($l21, 360.0));
if (((((int)(($l21 < (0.0)))) === 0))) { goto B399; }
$l21 = $l21 + (360.0);
if ((($l21 != (360.0)))) { goto B399; }
$l21 = 0.0;
B399:
F1904::run(($l2 + 32) & 0xFFFFFFFF, $l21 * (0.017453292519943295));
$l26 = $l23 * (0.5);
$l21 = (namespace\__loadF64($l2 + 40));
$l27 = ($l16 - $l13) * (0.5);
$l23 = (namespace\__loadF64($l2 + 32));
$l28 = ($l26 * $l21) + ($l27 * $l23);
$l29 = $l28 * $l28;
$l30 = $l19 * $l19;
$l19 = ($l27 * $l21) - ($l26 * $l23);
$l27 = $l19 * $l19;
$l26 = $l20 * $l20;
$l20 = (namespace\__fdiv($l29, $l30)) + (namespace\__fdiv($l27, $l26));
if (((((int)(($l20 > (1.0)))) === 0))) { goto B410; }
$l20 = sqrt($l20);
$l25 = $l25 * $l20;
$l26 = $l25 * $l25;
$l24 = $l24 * $l20;
$l30 = $l24 * $l24;
B410:
$l20 = 0.0;
$l29 = $l29 * $l26;
$l27 = $l27 * $l30;
$l31 = $l29 + $l27;
if (((((int)(($l31 > (1.0E-12)))) === 0))) { goto B433; }
$l30 = (($l26 * $l30) - $l27) - $l29;
if (((((int)(($l30 > (0.0)))) === 0))) { goto B433; }
$l20 = sqrt((namespace\__fdiv($l30, $l31)));
B433:
$l30 = (($l18 ^ $l22) & 1) ? $l20 : (-$l20);
$l20 = (namespace\__fdiv(($l19 * $l24), $l25)) * $l30;
$l26 = -$l28;
$l30 = (namespace\__fdiv(($l25 * $l26), $l24)) * $l30;
$l27 = ($l23 * $l20) + ($l21 * $l30);
$l29 = ($l16 + $l13) * (0.5);
$l31 = ($l21 * $l20) - ($l23 * $l30);
$l15 = ($l15 + $l14) * (0.5);
$l16 = namespace\__fdiv(($l28 - $l20), $l24);
$l28 = namespace\__fdiv(($l19 - $l30), $l25);
$l32 = (F1905::run(1.0, 0.0, $l16, $l28));
$l16 = (F1905::run($l16, $l28, namespace\__fdiv(($l26 - $l20), $l24), namespace\__fdiv(((-$l19) - $l30), $l25)));
if (($l18 & 1)) { goto B459; }
if (((((int)(($l16 > (0.0)))) === 0))) { goto B458; }
$l16 = $l16 + (-6.283185307179586);
goto B458;
B459:
if (((((int)(($l16 < (0.0)))) === 0))) { goto B458; }
$l16 = $l16 + (6.283185307179586);
B458:
$l20 = $l29 + $l27;
$l28 = $l15 + $l31;
$l15 = \ceil((namespace\__fdiv((\abs($l16)), (1.5707963267948966))));
$l33 = (($l15 < (1.0))) ? 1 : (namespace\__sat_u64($l15));
$l34 = (\is_int($v64 = $l33 + -1) ? $v64 : namespace\__add64($l33, -1));
$l27 = namespace\__fdiv($l16, (namespace\__u64tof($l33)));
$l16 = (F1906::run($l27 * (0.25))) * (1.3333333333333333);
$l35 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l33 === $l35))) { goto B90; }
$l30 = $l32 + ($l27 * (namespace\__u64tof($l35)));
F1904::run(($l2 + 16) & 0xFFFFFFFF, $l30);
$l15 = (namespace\__loadF64($l2 + 16));
$l19 = (namespace\__loadF64($l2 + 24));
F1904::run($l2, $l27 + $l30);
$l30 = $l25 * ($l15 + ($l16 * $l19));
$l15 = $l24 * ($l19 - ($l16 * $l15));
$l29 = ($l21 * $l30) + ($l20 + ($l23 * $l15));
$l31 = ($l28 + ($l21 * $l15)) - ($l23 * $l30);
$l30 = (namespace\__loadF64($l2));
$l26 = (namespace\__loadF64($l2 + 8));
$l15 = $l25 * ($l30 - ($l16 * $l26));
$l19 = $l24 * ($l26 + ($l16 * $l30));
$l36 = ($l21 * $l15) + ($l20 + ($l23 * $l19));
$l37 = ($l28 + ($l21 * $l19)) - ($l23 * $l15);
$l15 = $l14;
$l19 = $l13;
if ((($l34 === $l35))) { goto B505; }
$l15 = $l25 * $l30;
$l30 = $l24 * $l26;
$l19 = ($l21 * $l15) + ($l20 + ($l23 * $l30));
$l15 = ($l28 + ($l21 * $l30)) - ($l23 * $l15);
B505:
F1859::run(($l2 + 72) & 0xFFFFFFFF, $l31, $l29, $l37, $l36, $l15, $l19);
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : namespace\__add64($l35, 1));
continue 1;
}
B392:
F1471::run(($l2 + 72) & 0xFFFFFFFF, $l14, $l13);
B90:
$l7 = $l5;
$l8 = $l5;
continue 1;
B63:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 88)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 80)));
namespace\__storeI64($l0, (namespace\__loadI64($l2 + 72)));
$__bloodpdfEngineG0 = ($l2 + 96) & 0xFFFFFFFF;
return;
B62:
$l8 = $l5;
$l13 = $l11;
$l14 = $l12;
continue 1;
}
}
}
