<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2669 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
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
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l3 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 1;
if (((((int)(($l2 === 0))) === 0))) { goto B33; }
$l5 = 0;
goto B32;
B33:
$l6 = (namespace\__loadI328U($l1));
$l7 = (($l6 === 45)) ? (PHP_INT_MIN) : 0;
$l6 = ($l6 + 4294967253) & 0xFFFFFFFF;
$l8 = $l6 & 4294967293;
$l9 = ((int)((($l6 & 253) === 0)));
$l5 = (\is_int($v64 = $l2 - $l9) ? $v64 : namespace\__sub64($l2, $l9));
if (((($l5 ^ \PHP_INT_MIN) < (16 ^ \PHP_INT_MIN)))) { goto B50; }
$l6 = ($l1 + ((int)((($l8 & 255) === 0)))) & 0xFFFFFFFF;
$l8 = (namespace\__loadI32($l6)) ^ 808464432;
$l10 = ((($l8 + 101058054) & 0xFFFFFFFF) | $l8) & 4042322160;
if (($l10)) { goto B55; }
if ((($l5 !== 16))) { goto B62; }
$l8 = (namespace\__loadI328U($l6)) ^ 48;
$l10 = (namespace\__loadI328U($l6 + 1)) ^ 48;
$l11 = (namespace\__loadI328U($l6 + 3)) ^ 48;
$l12 = (namespace\__loadI328U($l6 + 2)) ^ 48;
$l13 = (namespace\__loadI328U($l6 + 4)) ^ 48;
$l14 = (namespace\__loadI328U($l6 + 5)) ^ 48;
$l15 = (namespace\__loadI328U($l6 + 7)) ^ 48;
$l16 = (namespace\__loadI328U($l6 + 6)) ^ 48;
$l17 = (namespace\__loadI328U($l6 + 12)) ^ 48;
$l18 = (namespace\__loadI328U($l6 + 13)) ^ 48;
$l19 = (namespace\__loadI328U($l6 + 15)) ^ 48;
$l20 = (namespace\__loadI328U($l6 + 14)) ^ 48;
$l21 = (namespace\__loadI328U($l6 + 8)) ^ 48;
$l22 = (namespace\__loadI328U($l6 + 9)) ^ 48;
$l23 = (namespace\__loadI328U($l6 + 11)) ^ 48;
$l6 = (namespace\__loadI328U($l6 + 10)) ^ 48;
if ((((((((int)((($l8 & 255) > 9))) | ((((int)((($l10 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l11 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l12 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)((($l13 & 255) > 9))) | ((((int)((($l14 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l15 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l16 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)((($l17 & 255) > 9))) | ((((int)((($l18 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l19 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l20 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)((($l21 & 255) > 9))) | ((((int)((($l22 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l23 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l6 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535)) { goto B62; }
$t23 = F2614::run($l8, $l10, $l12, $l11, $l13, $l14, $l16, $l15, $l21, $l22, $l6, $l23, $l17, $l18, $l20, $l19);
$l5 = $l7 | (\unpack('q', \pack('e', (namespace\__u64tof($t23))))[1]);
goto B49;
B62:
F2746::run($l3, $l1, $l2, $l9, 0, 0);
$l5 = (namespace\__loadI64($l3 + 8));
$l4 = (namespace\__loadI64($l3));
goto B32;
B55:
$l10 = namespace\__ctz32($l10);
$l6 = $l10 & 24;
if ((($l6 === 0))) { goto B110; }
$l9 = namespace\__add64((($l10 >> (3 & 31))), $l9);
$l24 = ((namespace\__mul32((((namespace\__mul32((($l8 << (((32 - $l6) & 0xFFFFFFFF) & 31)) & 0xFFFFFFFF), 2561)) >> (8 & 31)) & 16711935), 6553601)) >> (16 & 31));
if ((((($l8 >> ($l6 & 31)) & 255) !== 30))) { goto B45; }
$l5 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l25 = (\is_int($v64 = $l2 - $l5) ? $v64 : namespace\__sub64($l2, $l5));
if ((((15 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN)))) { goto B119; }
$l8 = ((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
$t29 = namespace\__loadI328U($l8);
$l6 = ($l25 & 0xFFFFFFFF);
$t30 = namespace\__loadI328U((($l6 + 1288264) & 0xFFFFFFFF));
$l10 = ($t29 ^ 48) & $t30;
$t31 = namespace\__loadI328U($l8 + 1);
$t32 = namespace\__loadI328U((($l6 + 1288265) & 0xFFFFFFFF));
$l11 = ($t31 ^ 48) & $t32;
$t33 = namespace\__loadI328U($l8 + 3);
$t34 = namespace\__loadI328U((($l6 + 1288267) & 0xFFFFFFFF));
$l12 = ($t33 ^ 48) & $t34;
$t35 = namespace\__loadI328U($l8 + 2);
$t36 = namespace\__loadI328U((($l6 + 1288266) & 0xFFFFFFFF));
$l13 = ($t35 ^ 48) & $t36;
$t37 = namespace\__loadI328U($l8 + 4);
$t38 = namespace\__loadI328U((($l6 + 1288268) & 0xFFFFFFFF));
$l14 = ($t37 ^ 48) & $t38;
$t39 = namespace\__loadI328U($l8 + 5);
$t40 = namespace\__loadI328U((($l6 + 1288269) & 0xFFFFFFFF));
$l15 = ($t39 ^ 48) & $t40;
$t41 = namespace\__loadI328U($l8 + 7);
$t42 = namespace\__loadI328U((($l6 + 1288271) & 0xFFFFFFFF));
$l16 = ($t41 ^ 48) & $t42;
$t43 = namespace\__loadI328U($l8 + 6);
$t44 = namespace\__loadI328U((($l6 + 1288270) & 0xFFFFFFFF));
$l17 = ($t43 ^ 48) & $t44;
$t45 = namespace\__loadI328U($l8 + 12);
$t46 = namespace\__loadI328U((($l6 + 1288276) & 0xFFFFFFFF));
$l18 = ($t45 ^ 48) & $t46;
$t47 = namespace\__loadI328U($l8 + 13);
$t48 = namespace\__loadI328U((($l6 + 1288277) & 0xFFFFFFFF));
$l19 = ($t47 ^ 48) & $t48;
$t49 = namespace\__loadI328U($l8 + 15);
$t50 = namespace\__loadI328U((($l6 + 1288279) & 0xFFFFFFFF));
$l20 = ($t49 ^ 48) & $t50;
$t51 = namespace\__loadI328U($l8 + 14);
$t52 = namespace\__loadI328U((($l6 + 1288278) & 0xFFFFFFFF));
$l21 = ($t51 ^ 48) & $t52;
$t53 = namespace\__loadI328U($l8 + 8);
$t54 = namespace\__loadI328U((($l6 + 1288272) & 0xFFFFFFFF));
$l22 = ($t53 ^ 48) & $t54;
$t55 = namespace\__loadI328U($l8 + 9);
$t56 = namespace\__loadI328U((($l6 + 1288273) & 0xFFFFFFFF));
$l23 = ($t55 ^ 48) & $t56;
$t57 = namespace\__loadI328U($l8 + 11);
$t58 = namespace\__loadI328U((($l6 + 1288275) & 0xFFFFFFFF));
$l26 = ($t57 ^ 48) & $t58;
$t59 = namespace\__loadI328U($l8 + 10);
$t60 = namespace\__loadI328U((($l6 + 1288274) & 0xFFFFFFFF));
$l8 = ($t59 ^ 48) & $t60;
if ((((((((((int)((($l10 & 255) > 9))) | ((((int)((($l11 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l12 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l13 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)((($l14 & 255) > 9))) | ((((int)((($l15 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l16 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l17 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)((($l18 & 255) > 9))) | ((((int)((($l19 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l20 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l21 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)((($l22 & 255) > 9))) | ((((int)((($l23 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l26 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l8 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535) === 0))) { goto B124; }
F2746::run(($l3 + 48) & 0xFFFFFFFF, $l1, $l2, $l9, $l24, 1);
$l5 = (namespace\__loadI64($l3 + 56));
$l4 = (namespace\__loadI64($l3 + 48));
goto B32;
B124:
$t64 = namespace\__loadI64((((($l6 << (3 & 31)) & 0xFFFFFFFF) + 1288696) & 0xFFFFFFFF));
$t65 = F2614::run($l10, $l11, $l13, $l12, $l14, $l15, $l17, $l16, $l22, $l23, $l8, $l26, $l18, $l19, $l21, $l20);
F2616::run(($l3 + 32) & 0xFFFFFFFF, $l1, $l2, namespace\__add64(((\is_int($v64 = $t64 * $l24) ? $v64 : namespace\__mul64($t64, $l24))), $t65), (\is_int($v64 = 0 - $l25) ? $v64 : namespace\__sub64(0, $l25)), $l7);
$l5 = (namespace\__loadI64($l3 + 40));
$l4 = (namespace\__loadI64($l3 + 32));
goto B32;
B119:
$l6 = ($l1 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = (namespace\__loadI328U($l6)) ^ 48;
$l10 = (namespace\__loadI328U($l6 + 1)) ^ 48;
$l11 = (namespace\__loadI328U($l6 + 3)) ^ 48;
$l12 = (namespace\__loadI328U($l6 + 2)) ^ 48;
$l13 = (namespace\__loadI328U($l6 + 4)) ^ 48;
$l14 = (namespace\__loadI328U($l6 + 5)) ^ 48;
$l15 = (namespace\__loadI328U($l6 + 7)) ^ 48;
$l16 = (namespace\__loadI328U($l6 + 6)) ^ 48;
$l17 = (namespace\__loadI328U($l6 + 12)) ^ 48;
$l18 = (namespace\__loadI328U($l6 + 13)) ^ 48;
$l19 = (namespace\__loadI328U($l6 + 15)) ^ 48;
$l20 = (namespace\__loadI328U($l6 + 14)) ^ 48;
$l21 = (namespace\__loadI328U($l6 + 8)) ^ 48;
$l22 = (namespace\__loadI328U($l6 + 9)) ^ 48;
$l23 = (namespace\__loadI328U($l6 + 11)) ^ 48;
$l26 = (namespace\__loadI328U($l6 + 10)) ^ 48;
$l6 = (((((int)((($l8 & 255) > 9))) | ((((int)((($l10 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l11 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l12 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)((($l13 & 255) > 9))) | ((((int)((($l14 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l15 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l16 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)((($l17 & 255) > 9))) | ((((int)((($l18 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l19 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l20 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)((($l21 & 255) > 9))) | ((((int)((($l22 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l23 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l26 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF));
if (($l6 & 65535)) { goto B194; }
$l24 = namespace\__add64((F2614::run($l8, $l10, $l12, $l11, $l13, $l14, $l16, $l15, $l21, $l22, $l26, $l23, $l17, $l18, $l20, $l19)), ((\is_int($v64 = $l24 * 10000000000000000) ? $v64 : namespace\__mul64($l24, 10000000000000000))));
$l25 = (\is_int($v64 = $l9 + 17) ? $v64 : namespace\__add64($l9, 17));
if (((($l25 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B193; }
goto B47;
B194:
$l6 = namespace\__ctz32($l6);
$l9 = $l6;
if ((($l6 === 0))) { goto B240; }
$l27 = (namespace\__loadI328U((($l6 + 1288480) & 0xFFFFFFFF)));
$t89 = namespace\__loadI328U((($l6 + 1288481) & 0xFFFFFFFF));
$t90 = (((((((((((((((($l27) ? 0 : $l8) | ((($l27 === 1)) ? $l10 : 0)) | ((($l27 === 2)) ? $l12 : 0)) | ((($l27 === 3)) ? $l11 : 0)) | ((($l27 === 4)) ? $l13 : 0)) | ((($l27 === 5)) ? $l14 : 0)) | ((($l27 === 6)) ? $l16 : 0)) | ((($l27 === 7)) ? $l15 : 0)) | ((($l27 === 8)) ? $l21 : 0)) | ((($l27 === 9)) ? $l22 : 0)) | ((($l27 === 10)) ? $l26 : 0)) | ((($l27 === 11)) ? $l23 : 0)) | ((($l27 === 12)) ? $l17 : 0)) | ((($l27 === 13)) ? $l18 : 0)) | ((($l27 === 14)) ? $l20 : 0)) | ((($l27 === 15)) ? $l19 : 0);
$l27 = $t89;
$t91 = namespace\__loadI328U((($l6 + 1288482) & 0xFFFFFFFF));
$t92 = (((((((((((((((($l27) ? 0 : $l8) | ((($l27 === 1)) ? $l10 : 0)) | ((($l27 === 2)) ? $l12 : 0)) | ((($l27 === 3)) ? $l11 : 0)) | ((($l27 === 4)) ? $l13 : 0)) | ((($l27 === 5)) ? $l14 : 0)) | ((($l27 === 6)) ? $l16 : 0)) | ((($l27 === 7)) ? $l15 : 0)) | ((($l27 === 8)) ? $l21 : 0)) | ((($l27 === 9)) ? $l22 : 0)) | ((($l27 === 10)) ? $l26 : 0)) | ((($l27 === 11)) ? $l23 : 0)) | ((($l27 === 12)) ? $l17 : 0)) | ((($l27 === 13)) ? $l18 : 0)) | ((($l27 === 14)) ? $l20 : 0)) | ((($l27 === 15)) ? $l19 : 0);
$l27 = $t91;
$t93 = namespace\__loadI328U((($l6 + 1288483) & 0xFFFFFFFF));
$t94 = (((((((((((((((($l27) ? 0 : $l8) | ((($l27 === 1)) ? $l10 : 0)) | ((($l27 === 2)) ? $l12 : 0)) | ((($l27 === 3)) ? $l11 : 0)) | ((($l27 === 4)) ? $l13 : 0)) | ((($l27 === 5)) ? $l14 : 0)) | ((($l27 === 6)) ? $l16 : 0)) | ((($l27 === 7)) ? $l15 : 0)) | ((($l27 === 8)) ? $l21 : 0)) | ((($l27 === 9)) ? $l22 : 0)) | ((($l27 === 10)) ? $l26 : 0)) | ((($l27 === 11)) ? $l23 : 0)) | ((($l27 === 12)) ? $l17 : 0)) | ((($l27 === 13)) ? $l18 : 0)) | ((($l27 === 14)) ? $l20 : 0)) | ((($l27 === 15)) ? $l19 : 0);
$l27 = $t93;
$t95 = namespace\__loadI328U((($l6 + 1288484) & 0xFFFFFFFF));
$t96 = (((((((((((((((($l27) ? 0 : $l8) | ((($l27 === 1)) ? $l10 : 0)) | ((($l27 === 2)) ? $l12 : 0)) | ((($l27 === 3)) ? $l11 : 0)) | ((($l27 === 4)) ? $l13 : 0)) | ((($l27 === 5)) ? $l14 : 0)) | ((($l27 === 6)) ? $l16 : 0)) | ((($l27 === 7)) ? $l15 : 0)) | ((($l27 === 8)) ? $l21 : 0)) | ((($l27 === 9)) ? $l22 : 0)) | ((($l27 === 10)) ? $l26 : 0)) | ((($l27 === 11)) ? $l23 : 0)) | ((($l27 === 12)) ? $l17 : 0)) | ((($l27 === 13)) ? $l18 : 0)) | ((($l27 === 14)) ? $l20 : 0)) | ((($l27 === 15)) ? $l19 : 0);
$l27 = $t95;
$t97 = namespace\__loadI328U((($l6 + 1288485) & 0xFFFFFFFF));
$t98 = (((((((((((((((($l27) ? 0 : $l8) | ((($l27 === 1)) ? $l10 : 0)) | ((($l27 === 2)) ? $l12 : 0)) | ((($l27 === 3)) ? $l11 : 0)) | ((($l27 === 4)) ? $l13 : 0)) | ((($l27 === 5)) ? $l14 : 0)) | ((($l27 === 6)) ? $l16 : 0)) | ((($l27 === 7)) ? $l15 : 0)) | ((($l27 === 8)) ? $l21 : 0)) | ((($l27 === 9)) ? $l22 : 0)) | ((($l27 === 10)) ? $l26 : 0)) | ((($l27 === 11)) ? $l23 : 0)) | ((($l27 === 12)) ? $l17 : 0)) | ((($l27 === 13)) ? $l18 : 0)) | ((($l27 === 14)) ? $l20 : 0)) | ((($l27 === 15)) ? $l19 : 0);
$l27 = $t97;
$t99 = namespace\__loadI328U((($l6 + 1288486) & 0xFFFFFFFF));
$t100 = (((((((((((((((($l27) ? 0 : $l8) | ((($l27 === 1)) ? $l10 : 0)) | ((($l27 === 2)) ? $l12 : 0)) | ((($l27 === 3)) ? $l11 : 0)) | ((($l27 === 4)) ? $l13 : 0)) | ((($l27 === 5)) ? $l14 : 0)) | ((($l27 === 6)) ? $l16 : 0)) | ((($l27 === 7)) ? $l15 : 0)) | ((($l27 === 8)) ? $l21 : 0)) | ((($l27 === 9)) ? $l22 : 0)) | ((($l27 === 10)) ? $l26 : 0)) | ((($l27 === 11)) ? $l23 : 0)) | ((($l27 === 12)) ? $l17 : 0)) | ((($l27 === 13)) ? $l18 : 0)) | ((($l27 === 14)) ? $l20 : 0)) | ((($l27 === 15)) ? $l19 : 0);
$l27 = $t99;
$t101 = namespace\__loadI328U((($l6 + 1288487) & 0xFFFFFFFF));
$t102 = (((((((((((((((($l27) ? 0 : $l8) | ((($l27 === 1)) ? $l10 : 0)) | ((($l27 === 2)) ? $l12 : 0)) | ((($l27 === 3)) ? $l11 : 0)) | ((($l27 === 4)) ? $l13 : 0)) | ((($l27 === 5)) ? $l14 : 0)) | ((($l27 === 6)) ? $l16 : 0)) | ((($l27 === 7)) ? $l15 : 0)) | ((($l27 === 8)) ? $l21 : 0)) | ((($l27 === 9)) ? $l22 : 0)) | ((($l27 === 10)) ? $l26 : 0)) | ((($l27 === 11)) ? $l23 : 0)) | ((($l27 === 12)) ? $l17 : 0)) | ((($l27 === 13)) ? $l18 : 0)) | ((($l27 === 14)) ? $l20 : 0)) | ((($l27 === 15)) ? $l19 : 0);
$l27 = $t101;
$t103 = namespace\__loadI328U((($l6 + 1288488) & 0xFFFFFFFF));
$t104 = (((((((((((((((($l27) ? 0 : $l8) | ((($l27 === 1)) ? $l10 : 0)) | ((($l27 === 2)) ? $l12 : 0)) | ((($l27 === 3)) ? $l11 : 0)) | ((($l27 === 4)) ? $l13 : 0)) | ((($l27 === 5)) ? $l14 : 0)) | ((($l27 === 6)) ? $l16 : 0)) | ((($l27 === 7)) ? $l15 : 0)) | ((($l27 === 8)) ? $l21 : 0)) | ((($l27 === 9)) ? $l22 : 0)) | ((($l27 === 10)) ? $l26 : 0)) | ((($l27 === 11)) ? $l23 : 0)) | ((($l27 === 12)) ? $l17 : 0)) | ((($l27 === 13)) ? $l18 : 0)) | ((($l27 === 14)) ? $l20 : 0)) | ((($l27 === 15)) ? $l19 : 0);
$l27 = $t103;
$t105 = namespace\__loadI328U((($l6 + 1288489) & 0xFFFFFFFF));
$t106 = (((((((((((((((($l27) ? 0 : $l8) | ((($l27 === 1)) ? $l10 : 0)) | ((($l27 === 2)) ? $l12 : 0)) | ((($l27 === 3)) ? $l11 : 0)) | ((($l27 === 4)) ? $l13 : 0)) | ((($l27 === 5)) ? $l14 : 0)) | ((($l27 === 6)) ? $l16 : 0)) | ((($l27 === 7)) ? $l15 : 0)) | ((($l27 === 8)) ? $l21 : 0)) | ((($l27 === 9)) ? $l22 : 0)) | ((($l27 === 10)) ? $l26 : 0)) | ((($l27 === 11)) ? $l23 : 0)) | ((($l27 === 12)) ? $l17 : 0)) | ((($l27 === 13)) ? $l18 : 0)) | ((($l27 === 14)) ? $l20 : 0)) | ((($l27 === 15)) ? $l19 : 0);
$l27 = $t105;
$t107 = namespace\__loadI328U((($l6 + 1288490) & 0xFFFFFFFF));
$t108 = (((((((((((((((($l27) ? 0 : $l8) | ((($l27 === 1)) ? $l10 : 0)) | ((($l27 === 2)) ? $l12 : 0)) | ((($l27 === 3)) ? $l11 : 0)) | ((($l27 === 4)) ? $l13 : 0)) | ((($l27 === 5)) ? $l14 : 0)) | ((($l27 === 6)) ? $l16 : 0)) | ((($l27 === 7)) ? $l15 : 0)) | ((($l27 === 8)) ? $l21 : 0)) | ((($l27 === 9)) ? $l22 : 0)) | ((($l27 === 10)) ? $l26 : 0)) | ((($l27 === 11)) ? $l23 : 0)) | ((($l27 === 12)) ? $l17 : 0)) | ((($l27 === 13)) ? $l18 : 0)) | ((($l27 === 14)) ? $l20 : 0)) | ((($l27 === 15)) ? $l19 : 0);
$l27 = $t107;
$t109 = namespace\__loadI328U((($l6 + 1288491) & 0xFFFFFFFF));
$t110 = (((((((((((((((($l27) ? 0 : $l8) | ((($l27 === 1)) ? $l10 : 0)) | ((($l27 === 2)) ? $l12 : 0)) | ((($l27 === 3)) ? $l11 : 0)) | ((($l27 === 4)) ? $l13 : 0)) | ((($l27 === 5)) ? $l14 : 0)) | ((($l27 === 6)) ? $l16 : 0)) | ((($l27 === 7)) ? $l15 : 0)) | ((($l27 === 8)) ? $l21 : 0)) | ((($l27 === 9)) ? $l22 : 0)) | ((($l27 === 10)) ? $l26 : 0)) | ((($l27 === 11)) ? $l23 : 0)) | ((($l27 === 12)) ? $l17 : 0)) | ((($l27 === 13)) ? $l18 : 0)) | ((($l27 === 14)) ? $l20 : 0)) | ((($l27 === 15)) ? $l19 : 0);
$l27 = $t109;
$t111 = namespace\__loadI328U((($l6 + 1288492) & 0xFFFFFFFF));
$t112 = (((((((((((((((($l27) ? 0 : $l8) | ((($l27 === 1)) ? $l10 : 0)) | ((($l27 === 2)) ? $l12 : 0)) | ((($l27 === 3)) ? $l11 : 0)) | ((($l27 === 4)) ? $l13 : 0)) | ((($l27 === 5)) ? $l14 : 0)) | ((($l27 === 6)) ? $l16 : 0)) | ((($l27 === 7)) ? $l15 : 0)) | ((($l27 === 8)) ? $l21 : 0)) | ((($l27 === 9)) ? $l22 : 0)) | ((($l27 === 10)) ? $l26 : 0)) | ((($l27 === 11)) ? $l23 : 0)) | ((($l27 === 12)) ? $l17 : 0)) | ((($l27 === 13)) ? $l18 : 0)) | ((($l27 === 14)) ? $l20 : 0)) | ((($l27 === 15)) ? $l19 : 0);
$l27 = $t111;
$t113 = namespace\__loadI328U((($l6 + 1288493) & 0xFFFFFFFF));
$t114 = (((((((((((((((($l27) ? 0 : $l8) | ((($l27 === 1)) ? $l10 : 0)) | ((($l27 === 2)) ? $l12 : 0)) | ((($l27 === 3)) ? $l11 : 0)) | ((($l27 === 4)) ? $l13 : 0)) | ((($l27 === 5)) ? $l14 : 0)) | ((($l27 === 6)) ? $l16 : 0)) | ((($l27 === 7)) ? $l15 : 0)) | ((($l27 === 8)) ? $l21 : 0)) | ((($l27 === 9)) ? $l22 : 0)) | ((($l27 === 10)) ? $l26 : 0)) | ((($l27 === 11)) ? $l23 : 0)) | ((($l27 === 12)) ? $l17 : 0)) | ((($l27 === 13)) ? $l18 : 0)) | ((($l27 === 14)) ? $l20 : 0)) | ((($l27 === 15)) ? $l19 : 0);
$l27 = $t113;
$t115 = namespace\__loadI328U((($l6 + 1288494) & 0xFFFFFFFF));
$t116 = (((((((((((((((($l27) ? 0 : $l8) | ((($l27 === 1)) ? $l10 : 0)) | ((($l27 === 2)) ? $l12 : 0)) | ((($l27 === 3)) ? $l11 : 0)) | ((($l27 === 4)) ? $l13 : 0)) | ((($l27 === 5)) ? $l14 : 0)) | ((($l27 === 6)) ? $l16 : 0)) | ((($l27 === 7)) ? $l15 : 0)) | ((($l27 === 8)) ? $l21 : 0)) | ((($l27 === 9)) ? $l22 : 0)) | ((($l27 === 10)) ? $l26 : 0)) | ((($l27 === 11)) ? $l23 : 0)) | ((($l27 === 12)) ? $l17 : 0)) | ((($l27 === 13)) ? $l18 : 0)) | ((($l27 === 14)) ? $l20 : 0)) | ((($l27 === 15)) ? $l19 : 0);
$l27 = $t115;
$t117 = namespace\__loadI328U((($l6 + 1288495) & 0xFFFFFFFF));
$t118 = (((((((((((((((($l27) ? 0 : $l8) | ((($l27 === 1)) ? $l10 : 0)) | ((($l27 === 2)) ? $l12 : 0)) | ((($l27 === 3)) ? $l11 : 0)) | ((($l27 === 4)) ? $l13 : 0)) | ((($l27 === 5)) ? $l14 : 0)) | ((($l27 === 6)) ? $l16 : 0)) | ((($l27 === 7)) ? $l15 : 0)) | ((($l27 === 8)) ? $l21 : 0)) | ((($l27 === 9)) ? $l22 : 0)) | ((($l27 === 10)) ? $l26 : 0)) | ((($l27 === 11)) ? $l23 : 0)) | ((($l27 === 12)) ? $l17 : 0)) | ((($l27 === 13)) ? $l18 : 0)) | ((($l27 === 14)) ? $l20 : 0)) | ((($l27 === 15)) ? $l19 : 0);
$l27 = $t117;
$t119 = F2614::run($t90, $t92, $t94, $t96, $t98, $t100, $t102, $t104, $t106, $t108, $t110, $t112, $t114, $t116, $t118, (((((((((((((((($l27) ? 0 : $l8) | ((($l27 === 1)) ? $l10 : 0)) | ((($l27 === 2)) ? $l12 : 0)) | ((($l27 === 3)) ? $l11 : 0)) | ((($l27 === 4)) ? $l13 : 0)) | ((($l27 === 5)) ? $l14 : 0)) | ((($l27 === 6)) ? $l16 : 0)) | ((($l27 === 7)) ? $l15 : 0)) | ((($l27 === 8)) ? $l21 : 0)) | ((($l27 === 9)) ? $l22 : 0)) | ((($l27 === 10)) ? $l26 : 0)) | ((($l27 === 11)) ? $l23 : 0)) | ((($l27 === 12)) ? $l17 : 0)) | ((($l27 === 13)) ? $l18 : 0)) | ((($l27 === 14)) ? $l20 : 0)) | ((($l27 === 15)) ? $l19 : 0));
$t120 = namespace\__loadI64((((($l6 << (3 & 31)) & 0xFFFFFFFF) + 1288696) & 0xFFFFFFFF));
$l24 = namespace\__add64($t119, ((\is_int($v64 = $t120 * $l24) ? $v64 : namespace\__mul64($t120, $l24))));
B240:
$l9 = (\is_int($v64 = $l5 + $l9) ? $v64 : namespace\__add64($l5, $l9));
goto B46;
B193:
if ((($l24 !== 0))) { goto B297; }
F2747::run(($l3 + 64) & 0xFFFFFFFF, $l1, $l2, $l25, 0, -16, 1);
$l5 = (namespace\__loadI64($l3 + 72));
$l4 = (namespace\__loadI64($l3 + 64));
goto B32;
B297:
if ((((999999999999999999 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B307; }
$l6 = ((namespace\__loadI328U((($l1 + (($l25 & 0xFFFFFFFF))) & 0xFFFFFFFF))) + 4294967248) & 0xFFFFFFFF;
if (((($l6 & 255) > 9))) { goto B307; }
$l24 = namespace\__add64(((\is_int($v64 = $l24 * 10) ? $v64 : namespace\__mul64($l24, 10))), ($l6 & 255));
$l25 = (\is_int($v64 = $l9 + 18) ? $v64 : namespace\__add64($l9, 18));
if ((!(($l25 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B307; }
if ((((999999999999999999 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B307; }
$l6 = ((namespace\__loadI328U((($l1 + (($l25 & 0xFFFFFFFF))) & 0xFFFFFFFF))) + 4294967248) & 0xFFFFFFFF;
if (((($l6 & 255) > 9))) { goto B307; }
$l24 = namespace\__add64(((\is_int($v64 = $l24 * 10) ? $v64 : namespace\__mul64($l24, 10))), ($l6 & 255));
$l25 = (\is_int($v64 = $l9 + 19) ? $v64 : namespace\__add64($l9, 19));
B307:
if ((!(($l25 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B47; }
if (((((((namespace\__loadI328U((($l1 + (($l25 & 0xFFFFFFFF))) & 0xFFFFFFFF))) + 4294967248) & 0xFFFFFFFF) & 255) > 9))) { goto B47; }
F2747::run(($l3 + 80) & 0xFFFFFFFF, $l1, $l2, $l25, $l24, (\is_int($v64 = $l5 - $l25) ? $v64 : namespace\__sub64($l5, $l25)), 1);
$l5 = (namespace\__loadI64($l3 + 88));
$l4 = (namespace\__loadI64($l3 + 80));
goto B32;
B110:
F2733::run(($l3 + 16) & 0xFFFFFFFF, $l1, $l2);
$l5 = (namespace\__loadI64($l3 + 24));
$l4 = (namespace\__loadI64($l3 + 16));
goto B32;
B50:
if ((((7 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B351; }
if ((!((3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B350; }
$t140 = namespace\__loadI32((($l1 + ((int)((($l8 & 255) === 0)))) & 0xFFFFFFFF));
$l28 = (\is_int($v64 = 8 - $l5) ? $v64 : namespace\__sub64(8, $l5));
$t141 = namespace\__loadI32((((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$l24 = (((($t140 ^ 808464432)) << (($l28 << (3 & 63)) & 63)) & 4294967295) | ((($t141 ^ 808464432)) << (32 & 63));
$l25 = (((\is_int($v64 = $l24 + 434041037028460038) ? $v64 : namespace\__add64($l24, 434041037028460038))) | $l24) & -1085102592571150096;
if (((((int)(($l25 === 0))) === 0))) { goto B349; }
$t143 = F2637::run($l24);
$l5 = $l7 | (\unpack('q', \pack('e', (namespace\__u64tof($t143))))[1]);
goto B49;
B351:
$l24 = (namespace\__loadI64((($l1 + ((int)((($l8 & 255) === 0)))) & 0xFFFFFFFF))) ^ 3472328296227680304;
$l25 = (((\is_int($v64 = $l24 + 434041037028460038) ? $v64 : namespace\__add64($l24, 434041037028460038))) | $l24) & -1085102592571150096;
if ((($l25 === 0))) { goto B367; }
$l29 = namespace\__ctz64($l25);
$l30 = (($l29 >> 3) & 2305843009213693951);
$l28 = $l29 & 56;
if (((((namespace\__shru64($l24, $l28)) & 255) !== 30))) { goto B375; }
$t147 = ($l24 & ((-1 << ($l28 & 63)) ^ -1)) << (8 & 63);
$l28 = -256 << ($l28 & 63);
$l24 = $t147 | ($l28 & $l24);
$l25 = $l28 & $l25;
if (((((int)(($l25 === 0))) === 0))) { goto B384; }
$l24 = (F2637::run($l24));
if ((($l5 !== 8))) { goto B383; }
$t151 = namespace\__loadF64(((((((($l30 & 0xFFFFFFFF)) ^ 7) << (3 & 31)) & 0xFFFFFFFF) + 1288512) & 0xFFFFFFFF));
$l5 = $l7 | (\unpack('q', \pack('e', (namespace\__fdiv((namespace\__u64tof($l24)), $t151))))[1]);
goto B49;
B384:
$l5 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
$l28 = namespace\__ctz64($l25);
$l25 = (($l28 >> 3) & 2305843009213693951);
if (((($l5 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN)))) { goto B382; }
if ((!(($l29 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B382; }
F2733::run(($l3 + 144) & 0xFFFFFFFF, $l1, $l2);
$l5 = (namespace\__loadI64($l3 + 152));
$l4 = (namespace\__loadI64($l3 + 144));
goto B32;
B383:
$l5 = namespace\__add64((($l8 & 255) ? 1 : 2), $l30);
F2748::run(($l3 + 312) & 0xFFFFFFFF, $l1, $l2, $l9 | 8, $l2, $l24);
$l24 = (namespace\__loadI64($l3 + 312));
$l9 = (namespace\__loadI64($l3 + 320));
if ((($l9 !== $l2))) { goto B414; }
$t159 = namespace\__loadF64((((((((((\is_int($v64 = $l2 - $l5) ? $v64 : namespace\__sub64($l2, $l5))) & 0xFFFFFFFF)) & 15) << (3 & 31)) & 0xFFFFFFFF) + 1288512) & 0xFFFFFFFF));
$l5 = $l7 | (\unpack('q', \pack('e', (namespace\__fdiv(((float)$l24), $t159))))[1]);
goto B49;
B414:
$l5 = (\is_int($v64 = $l5 - $l9) ? $v64 : namespace\__sub64($l5, $l9));
goto B44;
B382:
$l5 = (\is_int($v64 = $l5 - $l25) ? $v64 : namespace\__sub64($l5, $l25));
$l9 = (\is_int($v64 = $l25 + $l9) ? $v64 : namespace\__add64($l25, $l9));
$l24 = (F2637::run($l24 << ((namespace\__sub64(0, ($l28 & 56))) & 63)));
goto B44;
B375:
if (((($l29 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B48; }
$l9 = (\is_int($v64 = $l30 + $l9) ? $v64 : namespace\__add64($l30, $l9));
$l5 = 0;
$l24 = (F2637::run($l24 << (((\is_int($v64 = 64 - $l28) ? $v64 : namespace\__sub64(64, $l28))) & 63)));
goto B44;
B367:
$l24 = (F2637::run($l24));
if ((($l5 === 8))) { goto B348; }
F2748::run(($l3 + 288) & 0xFFFFFFFF, $l1, $l2, $l9 | 8, $l2, $l24);
$l9 = (namespace\__loadI64($l3 + 296));
$l24 = (namespace\__loadI64($l3 + 288));
if ((((namespace\__loadI328U($l3 + 304)) !== 1))) { goto B449; }
F2746::run(($l3 + 128) & 0xFFFFFFFF, $l1, $l2, $l9, $l24, 1);
$l5 = (namespace\__loadI64($l3 + 136));
$l4 = (namespace\__loadI64($l3 + 128));
goto B32;
B449:
if ((($l9 !== $l2))) { goto B45; }
$l5 = $l7 | (\unpack('q', \pack('e', ((float)$l24)))[1]);
goto B49;
B350:
$l4 = 1;
$l5 = 1;
if ((!(($l9 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B32; }
$l8 = $l8 & 255;
$l6 = ((namespace\__loadI328U((($l1 + ((int)(($l8 === 0)))) & 0xFFFFFFFF))) + 4294967248) & 0xFFFFFFFF;
if (((($l6 & 255) < 10))) { goto B469; }
F2733::run(($l3 + 208) & 0xFFFFFFFF, $l1, $l2);
$l5 = (namespace\__loadI64($l3 + 216));
$l4 = (namespace\__loadI64($l3 + 208));
goto B32;
B469:
$l5 = $l6 & 255;
$l4 = ($l8) ? 1 : 2;
if ((!(($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B346; }
$l8 = (namespace\__loadI328U((($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l10 = ($l8 + 4294967248) & 0xFFFFFFFF;
if (((($l10 & 255) > 9))) { goto B486; }
$l5 = namespace\__add64(((\is_int($v64 = $l5 * 10) ? $v64 : namespace\__mul64($l5, 10))), ($l10 & 255));
$l4 = $l9 | 2;
if ((!(($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B346; }
$l6 = (namespace\__loadI328U((($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l8 = ($l6 + 4294967248) & 0xFFFFFFFF;
if (((($l8 & 255) > 9))) { goto B496; }
$l5 = namespace\__add64(((\is_int($v64 = $l5 * 10) ? $v64 : namespace\__mul64($l5, 10))), ($l8 & 255));
goto B346;
B496:
if (((($l6 & 255) === 46))) { goto B346; }
F2733::run(($l3 + 224) & 0xFFFFFFFF, $l1, $l2);
$l5 = (namespace\__loadI64($l3 + 232));
$l4 = (namespace\__loadI64($l3 + 224));
goto B32;
B486:
if (((($l8 & 255) === 46))) { goto B515; }
if (((($l8 & 223) === 69))) { goto B514; }
goto B347;
B515:
$l4 = $l9 | 2;
if ((!(($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B346; }
$l6 = ((namespace\__loadI328U((($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF))) + 4294967248) & 0xFFFFFFFF;
if (((($l6 & 255) < 10))) { goto B525; }
F2733::run(($l3 + 240) & 0xFFFFFFFF, $l1, $l2);
$l5 = (namespace\__loadI64($l3 + 248));
$l4 = (namespace\__loadI64($l3 + 240));
goto B32;
B525:
$l5 = $l7 | (\unpack('q', \pack('e', (namespace\__fdiv((namespace\__u64tof((namespace\__add64(((\is_int($v64 = $l5 * 10) ? $v64 : namespace\__mul64($l5, 10))), ($l6 & 255))))), (10.0)))))[1]);
goto B49;
B514:
$l5 = $l9 | 2;
if ((!(($l5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B347; }
$l8 = (((namespace\__loadI328U((($l1 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF))) + 4294967248) & 0xFFFFFFFF) & 255;
if ((($l8 < 10))) { goto B543; }
F2733::run(($l3 + 256) & 0xFFFFFFFF, $l1, $l2);
$l5 = (namespace\__loadI64($l3 + 264));
$l4 = (namespace\__loadI64($l3 + 256));
goto B32;
B543:
$t198 = namespace\__loadF64((((($l8 << (3 & 31)) & 0xFFFFFFFF) + 1288512) & 0xFFFFFFFF));
$l5 = $l7 | (\unpack('q', \pack('e', ($t198 * ((float)($l6 & 255)))))[1]);
goto B49;
B349:
$l30 = $l5 | -8;
$l29 = namespace\__ctz64($l25);
$l5 = (($l29 >> 3) & 2305843009213693951);
$l29 = $l29 & 56;
if (((((namespace\__shru64($l24, $l29)) & 255) !== 30))) { goto B562; }
$t200 = ($l24 & ((-1 << ($l29 & 63)) ^ -1)) << (8 & 63);
$l29 = -256 << ($l29 & 63);
$l24 = $t200 | ($l29 & $l24);
$l25 = $l29 & $l25;
if (((((int)(($l25 === 0))) === 0))) { goto B569; }
$t202 = F2637::run($l24);
$t203 = namespace\__loadF64(((((((($l5 & 0xFFFFFFFF)) ^ 7) << (3 & 31)) & 0xFFFFFFFF) + 1288512) & 0xFFFFFFFF));
$l5 = $l7 | (\unpack('q', \pack('e', (namespace\__fdiv((namespace\__u64tof($t202)), $t203))))[1]);
goto B49;
B569:
$l29 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l31 = namespace\__ctz64($l25);
$l25 = (($l31 >> 3) & 2305843009213693951);
if (((($l29 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN)))) { goto B578; }
if (((($l28 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B578; }
F2733::run(($l3 + 176) & 0xFFFFFFFF, $l1, $l2);
$l5 = (namespace\__loadI64($l3 + 184));
$l4 = (namespace\__loadI64($l3 + 176));
goto B32;
B578:
$l5 = (\is_int($v64 = $l29 - $l25) ? $v64 : namespace\__sub64($l29, $l25));
$l9 = namespace\__add64(((\is_int($v64 = $l30 + $l9) ? $v64 : namespace\__add64($l30, $l9))), $l25);
$l24 = (F2637::run($l24 << ((namespace\__sub64(0, ($l31 & 56))) & 63)));
goto B44;
B562:
if (((($l28 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B599; }
F2733::run(($l3 + 192) & 0xFFFFFFFF, $l1, $l2);
$l5 = (namespace\__loadI64($l3 + 200));
$l4 = (namespace\__loadI64($l3 + 192));
goto B32;
B599:
$l9 = namespace\__add64(((\is_int($v64 = $l30 + $l9) ? $v64 : namespace\__add64($l30, $l9))), $l5);
$l5 = 0;
$l24 = (F2637::run($l24 << (((\is_int($v64 = 64 - $l29) ? $v64 : namespace\__sub64(64, $l29))) & 63)));
goto B44;
B348:
$l5 = $l7 | (\unpack('q', \pack('e', (namespace\__u64tof($l24))))[1]);
goto B49;
B347:
F2733::run(($l3 + 272) & 0xFFFFFFFF, $l1, $l2);
$l5 = (namespace\__loadI64($l3 + 280));
$l4 = (namespace\__loadI64($l3 + 272));
goto B32;
B346:
$l5 = $l7 | (\unpack('q', \pack('e', (namespace\__u64tof($l5))))[1]);
B49:
$l4 = 0;
goto B32;
B48:
F2733::run(($l3 + 160) & 0xFFFFFFFF, $l1, $l2);
$l5 = (namespace\__loadI64($l3 + 168));
$l4 = (namespace\__loadI64($l3 + 160));
goto B32;
B47:
$l9 = $l25;
B46:
$l5 = (\is_int($v64 = $l5 - $l9) ? $v64 : namespace\__sub64($l5, $l9));
goto B44;
B45:
$l5 = 0;
B44:
if ((!(($l9 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B644; }
F2749::run(($l3 + 112) & 0xFFFFFFFF, $l1, $l2, $l9, $l5);
$l5 = (namespace\__loadI64($l3 + 120));
if ((((namespace\__loadI64($l3 + 112)) !== 0))) { goto B32; }
B644:
F2616::run(($l3 + 96) & 0xFFFFFFFF, $l1, $l2, $l24, $l5, $l7);
$l5 = (namespace\__loadI64($l3 + 104));
$l4 = (namespace\__loadI64($l3 + 96));
B32:
namespace\__storeI64($l0, $l4);
namespace\__storeI64($l0 + 8, $l5);
$__bloodpdfEngineG0 = ($l3 + 336) & 0xFFFFFFFF;
}
}
