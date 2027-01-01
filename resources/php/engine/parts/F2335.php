<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2335 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0.0;
$l44 = 0.0;
$l45 = 0;
$l46 = 0.0;
$l47 = 0.0;
$l12 = ($__bloodpdfEngineG0 - 608) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$l13 = (namespace\__loadI64($l2 + 8));
if (((((int)(($l13 === 0))) === 0))) { goto B40; }
$t2 = namespace\__loadI32($l2);
$t3 = namespace\__loadI64($l2 + 8);
$t4 = namespace\__loadI64($l2 + 16);
namespace\f154($t2, $t3, $t4);
goto B39;
B40:
$l14 = (namespace\__loadF64($l1 + 824));
$l15 = (namespace\__loadF64($l1 + 856));
F798::run(($l12 + 456) & 0xFFFFFFFF, $l1, $l14, $l15);
$t7 = namespace\__loadF64($l12 + 456);
$t8 = namespace\__loadI328U($l12 + 468);
$l16 = (F805::run($t7, $t8));
$t10 = namespace\__loadF64($l12 + 472);
$t11 = namespace\__loadI328U($l12 + 484);
$l17 = (F805::run($t10, $t11));
$t13 = namespace\__loadF64($l12 + 488);
$t14 = namespace\__loadI328U($l12 + 500);
$l18 = (F805::run($t13, $t14));
$t16 = namespace\__loadF64($l12 + 504);
$t17 = namespace\__loadI328U($l12 + 516);
$l19 = (F805::run($t16, $t17));
$l20 = (namespace\__loadF64($l1 + 808));
$l21 = 0.0;
$l22 = 0.0;
$l23 = (namespace\__loadF64($l12 + 560));
$t21 = namespace\__loadF64($l12 + 544);
$l14 = ($l14 - $l23) - $t21;
if (((((int)(($l14 >= (0.0)))) === 0))) { goto B76; }
$l22 = $l14;
if ((($l14 != (0.0)))) { goto B76; }
$l22 = 0.0;
B76:
$l24 = $l20 + $l23;
$l14 = (namespace\__loadF64($l12 + 592));
$t25 = namespace\__loadF64($l12 + 576);
$l20 = ((($l22 - $l19) - $l17) - $l14) - $t25;
if (((((int)(($l20 >= (0.0)))) === 0))) { goto B89; }
$l21 = $l20;
if ((($l20 != (0.0)))) { goto B89; }
$l21 = 0.0;
B89:
$l25 = ($l12 + 504) & 0xFFFFFFFF;
$l26 = ($l12 + 488) & 0xFFFFFFFF;
$l27 = ($l12 + 472) & 0xFFFFFFFF;
$l28 = 0;
$l29 = 0;
namespace\f78(($l12 + 8) & 0xFFFFFFFF, 0, 0, 0, 16, $l13, 0, 607748155);
namespace\__storeI64($l12 + 440, 0);
namespace\__storeI32($l12 + 436, 0);
namespace\__storeI64($l12 + 448, (namespace\__loadI64($l12 + 24)));
namespace\__storeI6432($l12 + 432, (namespace\__loadI64($l12 + 8)));
$l30 = ((($l13 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l13 : $l4;
$l31 = $l21 + (0.5);
$l32 = ($l19 + $l24) + $l14;
$l33 = (namespace\__loadI32($l2));
$l34 = 0.0;
$l35 = 0.0;
$l23 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l36 = ($l29 & 0xFFFFFFFF);
$l37 = ($l3 + $l36) & 0xFFFFFFFF;
$l38 = (($l36 * 104) & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l29))) { goto B136; }
$l39 = 0;
if ((!(($l29 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B140; }
$l39 = (namespace\__loadI328U($l37));
B140:
$l40 = (namespace\__loadI64($l6 + 136));
$l41 = ($l33 + $l38) & 0xFFFFFFFF;
$l36 = (namespace\__loadI32((($l41 + 88) & 0xFFFFFFFF)));
if ((!(($l36 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B135; }
$l42 = (namespace\__loadI32($l6 + 128));
$l36 = ($l42 + ((($l36 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = (namespace\__loadF64($l36 + 16));
$l43 = 0.0;
$l21 = (namespace\__loadF64($l36));
if (((((int)(($l21 >= (0.0)))) === 0))) { goto B159; }
$l43 = $l21;
if ((($l21 != (0.0)))) { goto B159; }
$l43 = 0.0;
B159:
$l44 = (namespace\__loadF64($l36 + 24));
if (((((int)(($l14 >= (0.0)))) === 0))) { goto B172; }
if ((($l14 != (0.0)))) { goto B171; }
B172:
$l14 = 0.0;
B171:
$l20 = (namespace\__loadF64($l36 + 8));
$l21 = 0.0;
if (((((int)(($l44 >= (0.0)))) === 0))) { goto B183; }
$l21 = $l44;
if ((($l44 != (0.0)))) { goto B183; }
$l21 = 0.0;
B183:
if (((((int)(($l20 >= (0.0)))) === 0))) { goto B192; }
if ((($l20 != (0.0)))) { goto B191; }
B192:
$l20 = 0.0;
B191:
$l45 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
$l46 = (namespace\__loadF64((($l41 + 24) & 0xFFFFFFFF)));
$l44 = (namespace\__loadF64((($l41 + 16) & 0xFFFFFFFF)));
$t52 = (($l39 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t52 === 0) { goto B206; } elseif ($t52 === 1) { goto B205; } else { goto B126; }
B206:
$l20 = ($l20 + ($l21 + $l44)) + (6.0);
goto B133;
B205:
if (((($l28 & 1) === 0))) { goto B134; }
$l47 = $l21 + ($l23 + $l44);
if (((((int)(($l47 <= $l31))) === 0))) { goto B134; }
$l20 = ($l20 + ($l21 + $l44)) + (6.0);
goto B132;
B136:
$t55 = namespace\__loadF64($l1 + 816);
$t56 = namespace\__loadF64($l12 + 552);
$t57 = namespace\__loadF64($l12 + 584);
$l20 = (namespace\__loadF64($l12 + 568));
$l14 = $l18 + ($t57 + ((($l28 & 1) ? ($l34 + $l35) : $l35) + ($l16 + $l20)));
$l21 = (($l15 + $t55) - $t56) - $l14;
if (((((int)(($l22 > (0.0)))) === 0))) { goto B228; }
if (((((namespace\__loadI328U($l12 + 603)) & 255) === 0))) { goto B228; }
if (((((int)(($l14 > (0.0)))) === 0))) { goto B228; }
namespace\__storeF64($l12 + 216, $l14);
namespace\__storeF64($l12 + 208, $l22);
namespace\__storeF64($l12 + 200, $l21);
namespace\__storeF64($l12 + 192, $l24);
$t63 = namespace\__loadI32($l12 + 600);
F1853::run($l0, ($l12 + 192) & 0xFFFFFFFF, $t63);
B228:
if (((((int)(($l16 > (0.0)))) === 0))) { goto B243; }
namespace\__storeF64($l12 + 160, $l24);
namespace\__storeF64($l12 + 176, $l22);
namespace\__storeF64($l12 + 184, $l16);
namespace\__storeF64($l12 + 168, $l21);
$l23 = ($l16 * (0.5)) + $l21;
F2343::run($l0, ($l12 + 456) & 0xFFFFFFFF, ($l12 + 160) & 0xFFFFFFFF, $l24, $l23, $l24 + $l22, $l23);
B243:
if (((((int)(($l18 > (0.0)))) === 0))) { goto B253; }
namespace\__storeF64($l12 + 128, $l24);
namespace\__storeF64($l12 + 152, $l18);
$l23 = ($l14 + $l21) - $l18;
namespace\__storeF64($l12 + 136, $l23);
namespace\__storeF64($l12 + 144, $l22);
$l23 = ($l18 * (0.5)) + $l23;
F2343::run($l0, $l26, ($l12 + 128) & 0xFFFFFFFF, $l24, $l23, $l24 + $l22, $l23);
B253:
if (((((int)(($l19 > (0.0)))) === 0))) { goto B264; }
namespace\__storeF64($l12 + 104, $l21);
namespace\__storeF64($l12 + 120, $l14);
namespace\__storeF64($l12 + 112, $l19);
namespace\__storeF64($l12 + 96, $l24);
$l23 = ($l19 * (0.5)) + $l24;
F2343::run($l0, $l25, ($l12 + 96) & 0xFFFFFFFF, $l23, $l21, $l23, $l14 + $l21);
B264:
$l23 = $l16 + $l21;
if (((((int)(($l17 > (0.0)))) === 0))) { goto B275; }
namespace\__storeF64($l12 + 72, $l21);
namespace\__storeF64($l12 + 80, $l17);
$l43 = ($l24 + $l22) - $l17;
namespace\__storeF64($l12 + 64, $l43);
namespace\__storeF64($l12 + 88, $l14);
$l43 = ($l17 * (0.5)) + $l43;
F2343::run($l0, $l27, ($l12 + 64) & 0xFFFFFFFF, $l43, $l21, $l43, $l14 + $l21);
B275:
$l21 = $l20 + $l23;
$l45 = (namespace\__loadI64($l2 + 16));
$l4 = (namespace\__loadI64($l12 + 440));
$l41 = $l33;
$l38 = (namespace\__loadI32($l12 + 432));
$l36 = $l38;
$l29 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l29))) { goto B299; }
namespace\__copy($__bloodpdfEngineM, ($l12 + 224) & 0xFFFFFFFF, $l41, 104);
if ((($l45 !== 0))) { goto B303; }
F331::run(($l12 + 224) & 0xFFFFFFFF);
B303:
namespace\__copy($__bloodpdfEngineM, ($l12 + 328) & 0xFFFFFFFF, ($l12 + 224) & 0xFFFFFFFF, 104);
if ((($l4 !== $l29))) { goto B298; }
namespace\f48(303874077, 543);
namespace\__trap();
B299:
if ((((namespace\__loadI64($l12 + 448)) === 0))) { goto B314; }
namespace\f85($l38);
B314:
$l29 = (namespace\__loadI64(0 + 1298840));
$l4 = $l29 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l4 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1)))) | ($l29 & -4294967296));
namespace\f154($l33, ($l33) ? ((($l45 === 0)) ? $l13 : 0) : $l13, $l45);
namespace\__storeI6432(0 + 1298840, $l29);
goto B39;
B298:
$t77 = namespace\__loadF64($l36);
$t78 = namespace\__loadF64($l12 + 328);
$t79 = namespace\__loadF64((($l36 + 8) & 0xFFFFFFFF));
$t80 = namespace\__loadF64($l12 + 336);
F615::run(($l12 + 328) & 0xFFFFFFFF, $t77 - $t78, ($l21 + $t79) - $t80, $l7, $l8);
namespace\__storeI64($l12 + 40, 0);
namespace\__storeI64($l12 + 32, 0);
namespace\__storeI64($l12 + 56, -4616189618054758400);
namespace\__storeI64($l12 + 48, -4616189618054758400);
F751::run($l0, ($l12 + 328) & 0xFFFFFFFF, $l5, $l6, $l7, $l8, $l9, $l10, $l11, ($l12 + 32) & 0xFFFFFFFF);
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
$l41 = ($l41 + 104) & 0xFFFFFFFF;
$l36 = ($l36 + 16) & 0xFFFFFFFF;
continue 1;
}
B135:
namespace\f48(303874077, 97);
namespace\__trap();
B134:
if ((!(($l45 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B126; }
if ((((namespace\__loadI328U((($l37 + 1) & 0xFFFFFFFF))) === 0))) { goto B126; }
$l36 = (namespace\__loadI32((($l41 + 192) & 0xFFFFFFFF)));
if ((!(($l36 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B127; }
$l47 = (namespace\__loadF64((((($l42 + ((($l36 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF)));
if (((((int)(($l47 >= (0.0)))) === 0))) { goto B357; }
if ((($l47 != (0.0)))) { goto B356; }
B357:
$l47 = 0.0;
B356:
$l20 = ($l20 + ($l21 + $l44)) + (6.0);
$t89 = namespace\__loadF64((($l41 + 120) & 0xFFFFFFFF));
if (((((int)((($l20 + ($l47 + $t89)) <= $l31))) === 0))) { goto B126; }
B133:
if (((($l28 & 1) === 0))) { goto B128; }
$l47 = $l21 + ($l23 + $l44);
B132:
if (((((int)(($l47 <= $l31))) === 0))) { goto B129; }
$l36 = (namespace\f74(($l12 + 432) & 0xFFFFFFFF, 16, 607748155));
namespace\__storeF64($l36 + 8, $l35 + $l43);
namespace\__storeF64($l36, ($l32 + $l23) + $l21);
$l28 = 1;
$l37 = ($l37 + 1) & 0xFFFFFFFF;
$l38 = ($l38 + 104) & 0xFFFFFFFF;
$l23 = $l23 + $l20;
$l29 = $l45;
$l21 = $l14 + ($l43 + $l46);
if ((($l34 > $l21))) { continue 1; }
$l29 = $l45;
if ((($l21 != $l21))) { continue 1; }
break;
}
$l34 = (($l34 == $l21)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l21))[1]) & (\unpack('q', \pack('e', $l34))[1]))))[1]) : $l21;
$l28 = 1;
$l29 = $l45;
continue 1;
B129:
$l35 = $l34 + $l35;
B128:
$l29 = $l45;
$l23 = $l20;
$l36 = (namespace\f74(($l12 + 432) & 0xFFFFFFFF, 16, 607748155));
namespace\__storeF64($l36 + 8, $l43 + $l35);
namespace\__storeF64($l36, $l32 + $l21);
$l34 = $l14 + ($l43 + $l46);
$l28 = 1;
continue 1;
B127:
namespace\f48(303874077, 194);
namespace\__trap();
B126:
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
$l41 = (namespace\f74(($l12 + 432) & 0xFFFFFFFF, 16, 607748155));
namespace\__storeF64($l41, $l32 + $l21);
$l36 = $l28 & 1;
$l21 = (($l36) ? ($l34 + $l35) : $l35) + $l43;
namespace\__storeF64($l41 + 8, $l21);
$l35 = $l14 + ($l21 + $l46);
$l23 = ($l36) ? (0.0) : $l23;
$l34 = ($l36) ? (0.0) : $l34;
$l28 = 0;
continue 1;
}
B39:
$__bloodpdfEngineG0 = ($l12 + 608) & 0xFFFFFFFF;
}
}
