<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F681 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 1344) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$l12 = (namespace\__loadI32(0 + 1299400));
$l13 = (namespace\__loadI64(0 + 1297808));
F57::run(($l11 + 320) & 0xFFFFFFFF, (int)(($l12 === 0)), $l13);
$l14 = (namespace\__loadI64(0 + 1299168));
namespace\__storeI64($l11 + 312, $l14);
if ((($l14 === 0))) { goto B30; }
namespace\__storeI64(0 + 1299168, 0);
B30:
if (((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) < namespace\__s32(0)))) { goto B57; }
$l14 = $l2;
if ((!namespace\__ltu64(((\is_int($v64 = $l1 + $l14) ? $v64 : namespace\__add64($l1, $l14))), 4294967296))) { goto B57; }
if (($l1)) { goto B63; }
if (($l2)) { goto B56; }
B63:
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(0)))) { goto B55; }
$l15 = $l4;
if ((!namespace\__ltu64(((\is_int($v64 = $l3 + $l15) ? $v64 : namespace\__add64($l3, $l15))), 4294967296))) { goto B55; }
if (($l3)) { goto B74; }
if (($l4)) { goto B54; }
B74:
if (((($l6 >= 0x80000000 ? $l6 - 0x100000000 : $l6) < namespace\__s32(0)))) { goto B53; }
$l16 = $l6;
if ((!namespace\__ltu64(((\is_int($v64 = $l5 + $l16) ? $v64 : namespace\__add64($l5, $l16))), 4294967296))) { goto B53; }
if (($l5)) { goto B85; }
if (($l6)) { goto B52; }
B85:
if (((($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8) < namespace\__s32(0)))) { goto B51; }
$l17 = $l8;
if ((!namespace\__ltu64(((\is_int($v64 = $l7 + $l17) ? $v64 : namespace\__add64($l7, $l17))), 4294967296))) { goto B51; }
if (($l7)) { goto B96; }
if (($l8)) { goto B50; }
B96:
F175::run(($l11 + 856) & 0xFFFFFFFF, $l0);
$l18 = 4294967295;
if ((((namespace\__loadI328U($l11 + 856)) === 0))) { goto B35; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 544) & 0xFFFFFFFF, ($l11 + 864) & 0xFFFFFFFF, 312);
if ((($l2 === 0))) { goto B43; }
F682::run(($l11 + 288) & 0xFFFFFFFF, $l1, $l14);
namespace\__storeI64($l11 + 528, (namespace\__loadI64($l11 + 304)));
namespace\__storeI64($l11 + 520, (namespace\__loadI64($l11 + 296)));
namespace\__storeI64($l11 + 512, (namespace\__loadI64($l11 + 288)));
namespace\f65(($l11 + 264) & 0xFFFFFFFF, ($l11 + 512) & 0xFFFFFFFF);
$l19 = (namespace\__loadI64($l11 + 280));
namespace\__storeI64($l11 + 1312, $l19);
namespace\__storeI64($l11 + 1304, (namespace\__loadI64($l11 + 272)));
namespace\__storeI64($l11 + 1296, (namespace\__loadI64($l11 + 264)));
F683::run(($l11 + 240) & 0xFFFFFFFF, ($l11 + 1296) & 0xFFFFFFFF);
$l14 = (namespace\__loadI64($l11 + 256));
$l20 = (namespace\__loadI64($l11 + 248));
$l6 = (namespace\__loadI32($l11 + 244));
$l2 = (namespace\__loadI32($l11 + 240));
if ((($l19 < 1))) { goto B134; }
namespace\f64(($l11 + 1296) & 0xFFFFFFFF);
B134:
namespace\__storeI32($l11 + 460, $l6);
namespace\__storeI64($l11 + 472, $l14);
namespace\__storeI64($l11 + 464, $l20);
namespace\__storeI32($l11 + 456, $l2);
$l6 = (int)(($l14 < -6917529027641081856));
$l20 = namespace\__add64((($l6) ? (((($l14 >> 56) & 255)) & 31) : $l20), -2);
if ((((5 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B143; }
$l6 = ($l6) ? (($l11 + 456) & 0xFFFFFFFF) : $l2;
$t35 = ($l20 & 0xFFFFFFFF);
if ($t35 === 0) { goto B160; } elseif ($t35 === 1) { goto B143; } elseif ($t35 === 2) { goto B143; } elseif ($t35 === 3) { goto B149; } elseif ($t35 === 4) { goto B159; } elseif ($t35 === 5) { goto B151; } else { goto B160; }
B160:
$t36 = namespace\__loadI648U(((((($l14 < -6917529027641081856)) ? (($l11 + 456) & 0xFFFFFFFF) : $l2) + 1) & 0xFFFFFFFF));
$t37 = namespace\__loadI648U($l6);
$l20 = namespace\__rotl64((namespace\__add64((($t36 << (8 & 63)) | $t37), -12385)), 56);
if ((((6 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B143; }
$t39 = ($l20 & 0xFFFFFFFF);
if ($t39 === 0) { goto B158; } elseif ($t39 === 1) { goto B157; } elseif ($t39 === 2) { goto B156; } elseif ($t39 === 3) { goto B155; } elseif ($t39 === 4) { goto B154; } elseif ($t39 === 5) { goto B153; } elseif ($t39 === 6) { goto B152; } else { goto B158; }
B159:
$t40 = namespace\__loadI6432U(((((($l14 < -6917529027641081856)) ? (($l11 + 456) & 0xFFFFFFFF) : $l2) + 2) & 0xFFFFFFFF));
$t41 = namespace\__loadI6432U($l6);
$l20 = ($t40 << (32 & 63)) | $t41;
if ((($l20 === 8243108373900584300))) { goto B150; }
if ((($l20 !== 8243122736490374508))) { goto B143; }
if ((($l14 < 1))) { goto B179; }
namespace\f64(($l11 + 456) & 0xFFFFFFFF);
B179:
namespace\__storeI64($l11 + 536, 4648594424748572672);
goto B45;
B158:
if ((($l14 < 1))) { goto B187; }
namespace\f64(($l11 + 456) & 0xFFFFFFFF);
B187:
namespace\__storeI64($l11 + 536, 4657460754573563003);
$l2 = 0;
$l6 = 1;
$l14 = 4659629981064002273;
goto B44;
B157:
if ((($l14 < 1))) { goto B198; }
namespace\f64(($l11 + 456) & 0xFFFFFFFF);
B198:
namespace\__storeI64($l11 + 536, 4655120158200818565);
$l2 = 0;
$l6 = 1;
$l14 = 4657460754573563003;
goto B44;
B156:
if ((($l14 < 1))) { goto B209; }
namespace\f64(($l11 + 456) & 0xFFFFFFFF);
B209:
namespace\__storeI64($l11 + 536, 4652950909720146739);
$l2 = 0;
$l6 = 1;
$l14 = 4655120158200818565;
goto B44;
B155:
if ((($l14 < 1))) { goto B220; }
namespace\f64(($l11 + 456) & 0xFFFFFFFF);
B220:
namespace\__storeI64($l11 + 536, 4650616558573448069);
$l2 = 0;
$l6 = 1;
$l14 = 4652950909720146739;
goto B44;
B154:
if ((($l14 < 1))) { goto B231; }
namespace\f64(($l11 + 456) & 0xFFFFFFFF);
B231:
namespace\__storeI64($l11 + 536, 4648447354073241354);
$l2 = 0;
$l6 = 1;
$l14 = 4650616558573448069;
goto B44;
B153:
if ((($l14 < 1))) { goto B242; }
namespace\f64(($l11 + 456) & 0xFFFFFFFF);
B242:
namespace\__storeI64($l11 + 536, 4646088066002824724);
$l2 = 0;
$l6 = 1;
$l14 = 4648447354073241354;
goto B44;
B152:
if ((($l14 < 1))) { goto B253; }
namespace\f64(($l11 + 456) & 0xFFFFFFFF);
B253:
namespace\__storeI64($l11 + 536, 4643943754445870858);
$l2 = 0;
$l6 = 1;
$l14 = 4646088066002824724;
goto B44;
B151:
$t52 = namespace\__loadI6432U(((((($l14 < -6917529027641081856)) ? (($l11 + 456) & 0xFFFFFFFF) : $l2) + 3) & 0xFFFFFFFF));
$t53 = namespace\__loadI6432U($l6);
if ((((($t52 << (32 & 63)) | $t53) !== 7235436787812950388))) { goto B143; }
if ((($l14 < 1))) { goto B268; }
namespace\f64(($l11 + 456) & 0xFFFFFFFF);
B268:
namespace\__storeI64($l11 + 536, 4650177721492570112);
$l2 = 0;
$l6 = 1;
$l14 = 4653098024375943168;
goto B44;
B150:
if ((($l14 < 1))) { goto B279; }
namespace\f64(($l11 + 456) & 0xFFFFFFFF);
B279:
namespace\__storeI64($l11 + 536, 4653098024375943168);
goto B45;
B149:
$t57 = namespace\__loadI6432U(((((($l14 < -6917529027641081856)) ? (($l11 + 456) & 0xFFFFFFFF) : $l2) + 1) & 0xFFFFFFFF));
$t58 = namespace\__loadI6432U($l6);
if ((((($t57 << (32 & 63)) | $t58) === 7809636913960674668))) { goto B49; }
B143:
if (((((namespace\f322(($l11 + 456) & 0xFFFFFFFF, 1219816)) & 1) === 0))) { goto B48; }
F684::run(($l11 + 1320) & 0xFFFFFFFF, ($l11 + 456) & 0xFFFFFFFF, 1219816);
if ((((namespace\__loadI64($l11 + 472)) >= 1))) { goto B47; }
goto B46;
B57:
F51::run(1176104254, 4294967295);
namespace\__trap();
B56:
F51::run(1176104254, 4294967295);
namespace\__trap();
B55:
F51::run(1176104254, 4294967295);
namespace\__trap();
B54:
F51::run(1176104254, 4294967295);
namespace\__trap();
B53:
F51::run(1176104254, 4294967295);
namespace\__trap();
B52:
F51::run(1176104254, 4294967295);
namespace\__trap();
B51:
F51::run(1176104254, 4294967295);
namespace\__trap();
B50:
F51::run(1176104254, 4294967295);
namespace\__trap();
B49:
if ((($l14 < 1))) { goto B325; }
namespace\f64(($l11 + 456) & 0xFFFFFFFF);
B325:
namespace\__storeI64($l11 + 536, 4648594424748572672);
$l2 = 0;
$l6 = 1;
$l14 = 4652077677585367040;
goto B44;
B48:
$l19 = 0;
$l14 = (namespace\__loadI64($l11 + 472));
$t66 = namespace\__loadI64($l11 + 464);
$l6 = (int)(($l14 < -6917529027641081856));
$l21 = ($l6) ? (((($l14 >> 56) & 255)) & 31) : $t66;
if ((($l21 !== 0))) { goto B338; }
namespace\__zero24($l11 + 1320);
goto B337;
B338:
$l8 = (namespace\__loadI32($l11 + 456));
$l2 = 0;
namespace\f78(($l11 + 216) & 0xFFFFFFFF, 0, 0, 0, 24, (((63 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))) ? 16 : 4, 0, 2291520327);
namespace\__storeI64($l11 + 424, 0);
namespace\__storeI32($l11 + 420, 0);
namespace\__storeI64($l11 + 432, (namespace\__loadI64($l11 + 232)));
namespace\__storeI6432($l11 + 416, (namespace\__loadI64($l11 + 216)));
$l8 = ($l6) ? (($l11 + 456) & 0xFFFFFFFF) : $l8;
$l22 = 0;
if (((($l21 ^ \PHP_INT_MIN) < (64 ^ \PHP_INT_MIN)))) { goto B367; }
$l23 = (\is_int($v64 = $l21 + -64) ? $v64 : namespace\__add64($l21, -64));
$l19 = 0;
$l2 = 0;
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l23 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B367; }
if ((!namespace\__ltu64(31, ((\is_int($v64 = $l21 - $l22) ? $v64 : namespace\__sub64($l21, $l22)))))) { goto B363; }
$l14 = $l22 | 32;
if ((!namespace\__ltu64(31, ((\is_int($v64 = $l21 - $l14) ? $v64 : namespace\__sub64($l21, $l14)))))) { goto B364; }
$l6 = ($l8 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l24 = (namespace\__loadI328U($l6 + 16));
$l1 = $l24 & 15;
$t76 = namespace\__loadI328U($l6 + 17);
$t77 = (int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24));
$l24 = $t76;
$l1 = $l24 & 15;
$t78 = namespace\__loadI328U($l6 + 19);
$t79 = $t77 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (1 & 31)) & 0xFFFFFFFF);
$l24 = $t78;
$l1 = $l24 & 15;
$t80 = namespace\__loadI328U($l6 + 18);
$t81 = (((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (3 & 31)) & 0xFFFFFFFF;
$l24 = $t80;
$l1 = $l24 & 15;
$t82 = namespace\__loadI328U($l6 + 20);
$t83 = $t79 | ($t81 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (2 & 31)) & 0xFFFFFFFF));
$l24 = $t82;
$l1 = $l24 & 15;
$t84 = namespace\__loadI328U($l6 + 21);
$t85 = (int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24));
$l24 = $t84;
$l1 = $l24 & 15;
$t86 = namespace\__loadI328U($l6 + 23);
$t87 = $t85 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (1 & 31)) & 0xFFFFFFFF);
$l24 = $t86;
$l1 = $l24 & 15;
$t88 = namespace\__loadI328U($l6 + 22);
$t89 = (((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (3 & 31)) & 0xFFFFFFFF;
$l24 = $t88;
$l1 = $l24 & 15;
$t90 = namespace\__loadI328U($l6 + 28);
$t91 = $t83 | ((($t87 | ($t89 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF);
$l24 = $t90;
$l1 = $l24 & 15;
$t92 = namespace\__loadI328U($l6 + 29);
$t93 = (int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24));
$l24 = $t92;
$l1 = $l24 & 15;
$t94 = namespace\__loadI328U($l6 + 31);
$t95 = $t93 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (1 & 31)) & 0xFFFFFFFF);
$l24 = $t94;
$l1 = $l24 & 15;
$t96 = namespace\__loadI328U($l6 + 30);
$t97 = (((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (3 & 31)) & 0xFFFFFFFF;
$l24 = $t96;
$l1 = $l24 & 15;
$t98 = namespace\__loadI328U($l6 + 24);
$t99 = (($t95 | ($t97 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF;
$l24 = $t98;
$l1 = $l24 & 15;
$t100 = namespace\__loadI328U($l6 + 25);
$t101 = (int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24));
$l24 = $t100;
$l1 = $l24 & 15;
$t102 = namespace\__loadI328U($l6 + 27);
$t103 = $t101 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (1 & 31)) & 0xFFFFFFFF);
$l24 = $t102;
$l1 = $l24 & 15;
$t104 = namespace\__loadI328U($l6 + 26);
$t105 = (((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (3 & 31)) & 0xFFFFFFFF;
$l24 = $t104;
$l1 = $l24 & 15;
$t106 = namespace\__loadI328U($l6);
$t107 = (($t91 | ($t99 | ((($t103 | ($t105 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)))) << (48 & 63);
$l24 = $t106;
$l1 = $l24 & 15;
$t108 = namespace\__loadI328U($l6 + 1);
$t109 = (int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24));
$l24 = $t108;
$l1 = $l24 & 15;
$t110 = namespace\__loadI328U($l6 + 3);
$t111 = $t109 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (1 & 31)) & 0xFFFFFFFF);
$l24 = $t110;
$l1 = $l24 & 15;
$t112 = namespace\__loadI328U($l6 + 2);
$t113 = (((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (3 & 31)) & 0xFFFFFFFF;
$l24 = $t112;
$l1 = $l24 & 15;
$t114 = namespace\__loadI328U($l6 + 4);
$t115 = $t111 | ($t113 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (2 & 31)) & 0xFFFFFFFF));
$l24 = $t114;
$l1 = $l24 & 15;
$t116 = namespace\__loadI328U($l6 + 5);
$t117 = (int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24));
$l24 = $t116;
$l1 = $l24 & 15;
$t118 = namespace\__loadI328U($l6 + 6);
$t119 = $t117 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (1 & 31)) & 0xFFFFFFFF);
$l24 = $t118;
$l1 = $l24 & 15;
$t120 = namespace\__loadI328U($l6 + 7);
$t121 = (((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (2 & 31)) & 0xFFFFFFFF;
$l24 = $t120;
$l1 = $l24 & 15;
$t122 = namespace\__loadI328U($l6 + 12);
$t123 = ($t115 | ((($t119 | (($t121 - ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 255;
$l24 = $t122;
$l1 = $l24 & 15;
$t124 = namespace\__loadI328U($l6 + 13);
$t125 = (int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24));
$l24 = $t124;
$l1 = $l24 & 15;
$t126 = namespace\__loadI328U($l6 + 14);
$t127 = $t125 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (1 & 31)) & 0xFFFFFFFF);
$l24 = $t126;
$l1 = $l24 & 15;
$t128 = namespace\__loadI328U($l6 + 15);
$t129 = (((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (2 & 31)) & 0xFFFFFFFF;
$l24 = $t128;
$l1 = $l24 & 15;
$t130 = namespace\__loadI328U($l6 + 8);
$t131 = (($t127 | (($t129 - ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (12 & 31)) & 0xFFFFFFFF;
$l24 = $t130;
$l1 = $l24 & 15;
$t132 = namespace\__loadI328U($l6 + 9);
$t133 = (int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24));
$l24 = $t132;
$l1 = $l24 & 15;
$t134 = namespace\__loadI328U($l6 + 11);
$t135 = $t133 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (1 & 31)) & 0xFFFFFFFF);
$l24 = $t134;
$l1 = $l24 & 15;
$t136 = namespace\__loadI328U($l6 + 10);
$t137 = (((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (3 & 31)) & 0xFFFFFFFF;
$l1 = $t136;
$l6 = $l1 & 15;
$t138 = $t107 | (((($t123 | ($t131 | ((($t135 | ($t137 | ((((int)(((((((($l6) ? 0 : 32) | ((($l6 === 9)) ? 9 : 0)) | ((($l6 === 10)) ? 10 : 0)) | ((($l6 === 12)) ? 12 : 0)) | ((($l6 === 13)) ? 13 : 0)) === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)))) & 65535) << (32 & 63));
$l6 = ($l8 + (($l22 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l24 = (namespace\__loadI328U($l6 + 16));
$l1 = $l24 & 15;
$t140 = namespace\__loadI328U($l6 + 17);
$t141 = (int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24));
$l24 = $t140;
$l1 = $l24 & 15;
$t142 = namespace\__loadI328U($l6 + 19);
$t143 = $t141 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (1 & 31)) & 0xFFFFFFFF);
$l24 = $t142;
$l1 = $l24 & 15;
$t144 = namespace\__loadI328U($l6 + 18);
$t145 = (((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (3 & 31)) & 0xFFFFFFFF;
$l24 = $t144;
$l1 = $l24 & 15;
$t146 = namespace\__loadI328U($l6 + 20);
$t147 = $t143 | ($t145 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (2 & 31)) & 0xFFFFFFFF));
$l24 = $t146;
$l1 = $l24 & 15;
$t148 = namespace\__loadI328U($l6 + 21);
$t149 = (int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24));
$l24 = $t148;
$l1 = $l24 & 15;
$t150 = namespace\__loadI328U($l6 + 23);
$t151 = $t149 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (1 & 31)) & 0xFFFFFFFF);
$l24 = $t150;
$l1 = $l24 & 15;
$t152 = namespace\__loadI328U($l6 + 22);
$t153 = (((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (3 & 31)) & 0xFFFFFFFF;
$l24 = $t152;
$l1 = $l24 & 15;
$t154 = namespace\__loadI328U($l6 + 28);
$t155 = $t147 | ((($t151 | ($t153 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF);
$l24 = $t154;
$l1 = $l24 & 15;
$t156 = namespace\__loadI328U($l6 + 29);
$t157 = (int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24));
$l24 = $t156;
$l1 = $l24 & 15;
$t158 = namespace\__loadI328U($l6 + 31);
$t159 = $t157 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (1 & 31)) & 0xFFFFFFFF);
$l24 = $t158;
$l1 = $l24 & 15;
$t160 = namespace\__loadI328U($l6 + 30);
$t161 = (((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (3 & 31)) & 0xFFFFFFFF;
$l24 = $t160;
$l1 = $l24 & 15;
$t162 = namespace\__loadI328U($l6 + 24);
$t163 = (($t159 | ($t161 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF;
$l24 = $t162;
$l1 = $l24 & 15;
$t164 = namespace\__loadI328U($l6 + 25);
$t165 = (int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24));
$l24 = $t164;
$l1 = $l24 & 15;
$t166 = namespace\__loadI328U($l6 + 27);
$t167 = $t165 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (1 & 31)) & 0xFFFFFFFF);
$l24 = $t166;
$l1 = $l24 & 15;
$t168 = namespace\__loadI328U($l6 + 26);
$t169 = (((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (3 & 31)) & 0xFFFFFFFF;
$l24 = $t168;
$l1 = $l24 & 15;
$t170 = namespace\__loadI328U($l6);
$t171 = ((($t155 | ($t163 | ((($t167 | ($t169 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)))) & 65535) << (16 & 63);
$l24 = $t170;
$l1 = $l24 & 15;
$t172 = namespace\__loadI328U($l6 + 1);
$t173 = (int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24));
$l24 = $t172;
$l1 = $l24 & 15;
$t174 = namespace\__loadI328U($l6 + 3);
$t175 = $t173 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (1 & 31)) & 0xFFFFFFFF);
$l24 = $t174;
$l1 = $l24 & 15;
$t176 = namespace\__loadI328U($l6 + 2);
$t177 = (((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (3 & 31)) & 0xFFFFFFFF;
$l24 = $t176;
$l1 = $l24 & 15;
$t178 = namespace\__loadI328U($l6 + 4);
$t179 = $t175 | ($t177 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (2 & 31)) & 0xFFFFFFFF));
$l24 = $t178;
$l1 = $l24 & 15;
$t180 = namespace\__loadI328U($l6 + 5);
$t181 = (int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24));
$l24 = $t180;
$l1 = $l24 & 15;
$t182 = namespace\__loadI328U($l6 + 6);
$t183 = $t181 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (1 & 31)) & 0xFFFFFFFF);
$l24 = $t182;
$l1 = $l24 & 15;
$t184 = namespace\__loadI328U($l6 + 7);
$t185 = (((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (2 & 31)) & 0xFFFFFFFF;
$l24 = $t184;
$l1 = $l24 & 15;
$t186 = namespace\__loadI328U($l6 + 12);
$t187 = ($t179 | ((($t183 | (($t185 - ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 255;
$l24 = $t186;
$l1 = $l24 & 15;
$t188 = namespace\__loadI328U($l6 + 13);
$t189 = (int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24));
$l24 = $t188;
$l1 = $l24 & 15;
$t190 = namespace\__loadI328U($l6 + 14);
$t191 = $t189 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (1 & 31)) & 0xFFFFFFFF);
$l24 = $t190;
$l1 = $l24 & 15;
$t192 = namespace\__loadI328U($l6 + 15);
$t193 = (((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (2 & 31)) & 0xFFFFFFFF;
$l24 = $t192;
$l1 = $l24 & 15;
$t194 = namespace\__loadI328U($l6 + 8);
$t195 = (($t191 | (($t193 - ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (12 & 31)) & 0xFFFFFFFF;
$l24 = $t194;
$l1 = $l24 & 15;
$t196 = namespace\__loadI328U($l6 + 9);
$t197 = (int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24));
$l24 = $t196;
$l1 = $l24 & 15;
$t198 = namespace\__loadI328U($l6 + 11);
$t199 = $t197 | ((((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (1 & 31)) & 0xFFFFFFFF);
$l24 = $t198;
$l1 = $l24 & 15;
$t200 = namespace\__loadI328U($l6 + 10);
$t201 = (((int)(((((((($l1) ? 0 : 32) | ((($l1 === 9)) ? 9 : 0)) | ((($l1 === 10)) ? 10 : 0)) | ((($l1 === 12)) ? 12 : 0)) | ((($l1 === 13)) ? 13 : 0)) === $l24))) << (3 & 31)) & 0xFFFFFFFF;
$l1 = $t200;
$l6 = $l1 & 15;
$l20 = $t138 | ($t171 | ((($t187 | ($t195 | ((($t199 | ($t201 | ((((int)(((((((($l6) ? 0 : 32) | ((($l6 === 9)) ? 9 : 0)) | ((($l6 === 10)) ? 10 : 0)) | ((($l6 === 12)) ? 12 : 0)) | ((($l6 === 13)) ? 13 : 0)) === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)))) & 65535));
$l14 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
if ((((1 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B385; }
$t203 = ($l14 & 0xFFFFFFFF);
if ($t203 === 0) { goto B647; } elseif ($t203 === 1) { goto B384; } else { goto B647; }
B647:
$l6 = $l2 & 1;
$l2 = 0;
if ((($l6 === 0))) { goto B383; }
if (((($l22 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B365; }
F685::run(($l11 + 192) & 0xFFFFFFFF, ($l8 + (($l19 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l22 - $l19) ? $v64 : namespace\__sub64($l22, $l19)), 2291520327);
$l14 = (namespace\__loadI64($l11 + 192));
$l20 = (namespace\__loadI64($l11 + 200));
$l25 = (namespace\__loadI64($l11 + 208));
$l6 = (namespace\f74(($l11 + 416) & 0xFFFFFFFF, 24, 2291520327));
namespace\__storeI64($l6 + 16, $l25);
namespace\__storeI64($l6 + 8, $l20);
namespace\__storeI64($l6, $l14);
goto B383;
B385:
$l14 = $l20 ^ -1;
$l14 = (($l14 << (1 & 63)) | ($l2 & 1)) ^ $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B383; }
$l20 = (namespace\__ctz64($l14)) | $l22;
if (($l2 & 1)) { goto B679; }
$l19 = $l20;
goto B678;
B679:
if (((($l20 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B366; }
if (((($l21 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B366; }
F685::run(($l11 + 168) & 0xFFFFFFFF, ($l8 + (($l19 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l20 - $l19) ? $v64 : namespace\__sub64($l20, $l19)), 2291520327);
$l20 = (namespace\__loadI64($l11 + 168));
$l25 = (namespace\__loadI64($l11 + 176));
$l26 = (namespace\__loadI64($l11 + 184));
$l6 = (namespace\f74(($l11 + 416) & 0xFFFFFFFF, 24, 2291520327));
namespace\__storeI64($l6 + 16, $l26);
namespace\__storeI64($l6 + 8, $l25);
namespace\__storeI64($l6, $l20);
B678:
$l2 = $l2 ^ 1;
$l14 = ((\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1))) & $l14;
continue 1;
}
B384:
$l19 = ($l2 & 1) ? $l19 : $l22;
$l2 = 1;
B383:
$l22 = (\is_int($v64 = $l22 + 64) ? $v64 : namespace\__add64($l22, 64));
continue 1;
}
B367:
$l20 = ((($l22 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))) ? $l21 : $l22;
$l6 = ($l8 + (($l22 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === $l22))) { goto B722; }
$l14 = (namespace\__loadI648U($l6));
$l1 = ((int)((($l14 ^ \PHP_INT_MIN) < (33 ^ \PHP_INT_MIN)))) & (((namespace\__shru64(4294981120, $l14)) & 0xFFFFFFFF));
if ((($l1 !== 1))) { goto B721; }
if (((($l2 & 1) === 0))) { goto B718; }
if (((($l22 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B720; }
F685::run(($l11 + 144) & 0xFFFFFFFF, ($l8 + (($l19 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l22 - $l19) ? $v64 : namespace\__sub64($l22, $l19)), 2291520327);
$l14 = (namespace\__loadI64($l11 + 144));
$l25 = (namespace\__loadI64($l11 + 152));
$l26 = (namespace\__loadI64($l11 + 160));
$l2 = (namespace\f74(($l11 + 416) & 0xFFFFFFFF, 24, 2291520327));
namespace\__storeI64($l2 + 16, $l26);
namespace\__storeI64($l2 + 8, $l25);
namespace\__storeI64($l2, $l14);
goto B718;
B722:
if (((($l2 & 1) === 0))) { goto B748; }
if (((($l21 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B719; }
F685::run(($l11 + 120) & 0xFFFFFFFF, ($l8 + (($l19 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l21 - $l19) ? $v64 : namespace\__sub64($l21, $l19)), 2291520327);
$l14 = (namespace\__loadI64($l11 + 120));
$l20 = (namespace\__loadI64($l11 + 128));
$l19 = (namespace\__loadI64($l11 + 136));
$l2 = (namespace\f74(($l11 + 416) & 0xFFFFFFFF, 24, 2291520327));
namespace\__storeI64($l2 + 16, $l19);
namespace\__storeI64($l2 + 8, $l20);
namespace\__storeI64($l2, $l14);
B748:
namespace\__storeI64($l11 + 1336, (namespace\__loadI64($l11 + 432)));
namespace\__storeI64($l11 + 1328, (namespace\__loadI64($l11 + 424)));
namespace\__storeI64($l11 + 1320, (namespace\__loadI64($l11 + 416)));
$l14 = (namespace\__loadI64($l11 + 472));
goto B337;
B721:
$l19 = ($l2 & 1) ? $l19 : $l22;
goto B718;
B720:
namespace\f48(1145760163, 173);
namespace\__trap();
B719:
namespace\f48(1145760163, 205);
namespace\__trap();
B718:
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
$l2 = $l1 ^ 1;
continue 1;
}
B366:
namespace\f48(1145760163, 123);
namespace\__trap();
B365:
namespace\f48(1145760163, 84);
namespace\__trap();
B364:
namespace\f48(672609599, 5);
namespace\__trap();
B363:
namespace\f48(672609599, 1);
namespace\__trap();
B337:
if ((($l14 < 1))) { goto B46; }
B47:
namespace\f64(($l11 + 456) & 0xFFFFFFFF);
B46:
$l14 = (namespace\__loadI64($l11 + 1336));
$l2 = (namespace\__loadI32($l11 + 1320));
$l20 = (namespace\__loadI64($l11 + 1328));
if ((($l20 === 2))) { goto B812; }
namespace\f325($l2, $l20, $l14);
namespace\__storeI64($l11 + 432, 0);
namespace\__storeI64($l11 + 424, 25);
$l6 = 0;
namespace\__storeI32($l11 + 420, 0);
namespace\__storeI32($l11 + 416, 1090722);
namespace\f192(($l11 + 512) & 0xFFFFFFFF, ($l11 + 416) & 0xFFFFFFFF);
namespace\f187(($l11 + 416) & 0xFFFFFFFF, 1090311, 61, 1783298499);
namespace\__storeF64($l11 + 536, (namespace\__loadF64($l11 + 416)));
$l2 = 1;
$l20 = (namespace\__loadI64($l11 + 432));
$l14 = (namespace\__loadI64($l11 + 424));
goto B44;
B812:
F686::run(($l11 + 416) & 0xFFFFFFFF, $l2);
if ((((namespace\__loadI328U($l11 + 416)) === 0))) { goto B837; }
namespace\f325($l2, 2, $l14);
namespace\__storeF64($l11 + 536, (namespace\__loadF64($l11 + 424)));
goto B836;
B837:
$l27 = (namespace\__loadF64($l11 + 424));
F686::run(($l11 + 416) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
namespace\f325($l2, 2, $l14);
$l28 = (namespace\__loadF64($l11 + 424));
if ((((namespace\__loadI328U($l11 + 416)) === 0))) { goto B835; }
namespace\__storeF64($l11 + 536, $l28);
B836:
$l20 = (namespace\__loadI64($l11 + 440));
$l14 = (namespace\__loadI64($l11 + 432));
$l2 = 1;
$l6 = 0;
goto B44;
B835:
if ((($l27 < (72.0)))) { goto B865; }
if ((($l28 < (72.0)))) { goto B865; }
namespace\__storeF64($l11 + 536, $l27);
$l14 = \unpack('q', \pack('e', $l28))[1];
$l2 = 0;
$l6 = 1;
goto B44;
B865:
$l6 = 0;
namespace\__storeI32($l11 + 540, 0);
namespace\__storeI32($l11 + 536, 1050831);
$l20 = 0;
$l2 = 1;
$l14 = 43;
goto B44;
B45:
$l2 = 0;
$l6 = 1;
$l14 = 4650177721492570112;
B44:
if ((((namespace\__loadI64($l11 + 528)) < 1))) { goto B888; }
namespace\f64(($l11 + 512) & 0xFFFFFFFF);
B888:
namespace\__storeI328($l11 + 456, $l2);
namespace\__storeI64($l11 + 480, $l20);
namespace\__storeI64($l11 + 472, $l14);
$l28 = (namespace\__loadF64($l11 + 536));
namespace\__storeF64($l11 + 464, $l28);
if ((($l6 === 0))) { goto B42; }
namespace\__storeI64($l11 + 768, $l14);
namespace\__storeF64($l11 + 760, $l28);
B43:
if ((($l4 === 0))) { goto B37; }
F682::run(($l11 + 96) & 0xFFFFFFFF, $l3, $l15);
namespace\__storeI64($l11 + 504, (namespace\__loadI64($l11 + 112)));
namespace\__storeI64($l11 + 496, (namespace\__loadI64($l11 + 104)));
namespace\__storeI64($l11 + 488, (namespace\__loadI64($l11 + 96)));
namespace\__storeI64($l11 + 1320, 0);
namespace\__storeI64($l11 + 1328, 0);
namespace\__storeI64($l11 + 1336, 0);
F684::run(($l11 + 1296) & 0xFFFFFFFF, ($l11 + 488) & 0xFFFFFFFF, 1219816);
$l21 = (namespace\__loadI64($l11 + 1312));
$l26 = (namespace\__loadI64($l11 + 1304));
$l8 = (namespace\__loadI32($l11 + 1296));
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 === $l26))) { goto B928; }
namespace\f65(($l11 + 72) & 0xFFFFFFFF, ($l8 + (namespace\__mul32((($l22 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
namespace\__storeI64($l11 + 1216, (namespace\__loadI64($l11 + 88)));
namespace\__storeI64($l11 + 1208, (namespace\__loadI64($l11 + 80)));
namespace\__storeI64($l11 + 1200, (namespace\__loadI64($l11 + 72)));
F684::run(($l11 + 1272) & 0xFFFFFFFF, ($l11 + 1200) & 0xFFFFFFFF, 1244936);
if ((((namespace\__loadI64($l11 + 1216)) < 1))) { goto B939; }
namespace\f64(($l11 + 1200) & 0xFFFFFFFF);
B939:
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
$l15 = (namespace\__loadI64($l11 + 1288));
$l25 = (namespace\__loadI64($l11 + 1280));
$l20 = $l25;
$l6 = (namespace\__loadI32($l11 + 1272));
$l2 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === 0))) { goto B927; }
namespace\f65(($l11 + 48) & 0xFFFFFFFF, $l2);
$l14 = (namespace\__loadI64($l11 + 64));
namespace\__storeI64($l11 + 1264, $l14);
$l19 = (namespace\__loadI64($l11 + 56));
namespace\__storeI64($l11 + 1256, $l19);
namespace\__storeI64($l11 + 1248, (namespace\__loadI64($l11 + 48)));
if (((((($l14 < -6917529027641081856)) ? (((($l14 >> 56) & 255)) & 31) : $l19) === 0))) { goto B968; }
$l19 = (namespace\__loadI64($l11 + 1264));
namespace\__storeI64($l11 + 1192, $l19);
namespace\__storeI64($l11 + 1184, (namespace\__loadI64($l11 + 1256)));
namespace\__storeI64($l11 + 1176, (namespace\__loadI64($l11 + 1248)));
if ((($l19 > 0))) { goto B979; }
if ((($l19 !== -5764607523034234880))) { goto B978; }
B979:
namespace\f73(($l11 + 1176) & 0xFFFFFFFF);
B978:
if ((($l14 < 1))) { goto B987; }
namespace\f64(($l11 + 1248) & 0xFFFFFFFF);
B987:
$l4 = (namespace\f74(($l11 + 1320) & 0xFFFFFFFF, 24, 3726713121));
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l11 + 1192)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l11 + 1184)));
namespace\__storeI64($l4, (namespace\__loadI64($l11 + 1176)));
goto B967;
B968:
if ((($l14 < 1))) { goto B967; }
namespace\f64(($l11 + 1248) & 0xFFFFFFFF);
B967:
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : namespace\__add64($l20, -1));
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
B928:
namespace\f325($l8, $l26, $l21);
$l20 = (namespace\__loadI64($l11 + 1328));
if ((namespace\__ltu64(((\is_int($v64 = $l20 + -5) ? $v64 : namespace\__add64($l20, -5))), -4))) { goto B39; }
namespace\__zero24($l11 + 1224);
$l19 = (namespace\__loadI64($l11 + 1336));
$l14 = $l20;
$l4 = (namespace\__loadI32($l11 + 1320));
$l2 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B1033; }
F686::run(($l11 + 416) & 0xFFFFFFFF, $l2);
if ((((namespace\__loadI328U($l11 + 416)) === 0))) { goto B1032; }
namespace\f325($l4, $l20, $l19);
if ((((namespace\__loadI64($l11 + 1240)) === 0))) { goto B1041; }
namespace\f85((namespace\__loadI6432U($l11 + 1224)));
B1041:
$l27 = (namespace\__loadF64($l11 + 440));
$l29 = (namespace\__loadF64($l11 + 432));
$l30 = (namespace\__loadF64($l11 + 424));
$l4 = 1;
$l2 = 0;
goto B38;
B1033:
namespace\f325($l4, $l20, $l19);
$l6 = (namespace\__loadI32($l11 + 1224));
$l14 = (namespace\__loadI64($l11 + 1232));
if ((((3 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B1026; }
$t308 = ($l14 & 0xFFFFFFFF);
if ($t308 === 0) { goto B1027; } elseif ($t308 === 1) { goto B1029; } elseif ($t308 === 2) { goto B1028; } elseif ($t308 === 3) { goto B1025; } else { goto B1027; }
B1032:
$l28 = (namespace\__loadF64($l11 + 424));
namespace\__storeF64((namespace\f74(($l11 + 1224) & 0xFFFFFFFF, 8, 3726713121)), $l28);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
B1029:
$l28 = (namespace\__loadF64($l6));
$l4 = 0;
$l2 = 1;
if ((((namespace\__loadI64($l11 + 1240)) === 0))) { goto B40; }
namespace\f85($l6);
goto B40;
B1028:
$l28 = (namespace\__loadF64((($l6 + 8) & 0xFFFFFFFF)));
$l27 = (namespace\__loadF64($l6));
$l4 = 0;
$l2 = 1;
if ((((namespace\__loadI64($l11 + 1240)) === 0))) { goto B41; }
namespace\f85($l6);
goto B41;
B1027:
namespace\f48(1863356560, 118);
namespace\__trap();
B1026:
$l28 = (namespace\__loadF64((($l6 + 24) & 0xFFFFFFFF)));
$l27 = (namespace\__loadF64((($l6 + 16) & 0xFFFFFFFF)));
$l29 = (namespace\__loadF64((($l6 + 8) & 0xFFFFFFFF)));
$l30 = (namespace\__loadF64($l6));
$l4 = 0;
$l2 = 1;
if ((((namespace\__loadI64($l11 + 1240)) === 0))) { goto B38; }
namespace\f85($l6);
goto B38;
B1025:
$l27 = (namespace\__loadF64((($l6 + 16) & 0xFFFFFFFF)));
$l28 = (namespace\__loadF64((($l6 + 8) & 0xFFFFFFFF)));
$l30 = (namespace\__loadF64($l6));
$l4 = 0;
$l2 = 1;
if ((((namespace\__loadI64($l11 + 1240)) === 0))) { goto B1126; }
namespace\f85($l6);
B1126:
$l29 = $l28;
goto B38;
B927:
namespace\f325($l6, $l25, $l15);
continue 1;
}
B42:
F687::run(($l11 + 456) & 0xFFFFFFFF);
F181::run(($l11 + 544) & 0xFFFFFFFF);
goto B35;
B41:
$l29 = $l28;
$l30 = $l27;
goto B38;
B40:
$l27 = $l28;
$l29 = $l28;
$l30 = $l28;
goto B38;
B39:
$t329 = namespace\__loadI32($l11 + 1320);
$t330 = namespace\__loadI64($l11 + 1336);
namespace\f325($t329, $l20, $t330);
namespace\__storeI64($l11 + 432, 0);
namespace\__storeI64($l11 + 424, 18);
$l2 = 0;
namespace\__storeI32($l11 + 420, 0);
namespace\__storeI32($l11 + 416, 1090703);
namespace\f192(($l11 + 488) & 0xFFFFFFFF, ($l11 + 416) & 0xFFFFFFFF);
namespace\f187(($l11 + 416) & 0xFFFFFFFF, 1089534, 27, 3726713121);
$l4 = 1;
$l27 = (namespace\__loadF64($l11 + 432));
$l29 = (namespace\__loadF64($l11 + 424));
$l30 = (namespace\__loadF64($l11 + 416));
B38:
if ((((namespace\__loadI64($l11 + 504)) < 1))) { goto B1170; }
namespace\f64(($l11 + 488) & 0xFFFFFFFF);
B1170:
namespace\__storeF64($l11 + 448, $l28);
namespace\__storeF64($l11 + 440, $l27);
namespace\__storeF64($l11 + 432, $l29);
namespace\__storeF64($l11 + 424, $l30);
namespace\__storeI328($l11 + 416, $l4);
if ((($l2 === 0))) { goto B36; }
namespace\__storeF64($l11 + 800, $l28);
namespace\__storeF64($l11 + 792, $l27);
namespace\__storeF64($l11 + 784, $l29);
namespace\__storeF64($l11 + 776, $l30);
B37:
F682::run(($l11 + 24) & 0xFFFFFFFF, $l5, $l16);
$l14 = (namespace\__loadI64($l11 + 40));
$l20 = (namespace\__loadI64($l11 + 32));
$l2 = (namespace\__loadI32($l11 + 28));
$l4 = (namespace\__loadI32($l11 + 24));
if ((((namespace\__loadI64($l11 + 728)) < 1))) { goto B1197; }
namespace\f64(($l11 + 712) & 0xFFFFFFFF);
B1197:
namespace\__storeI64($l11 + 728, $l14);
namespace\__storeI64($l11 + 720, $l20);
namespace\__storeI32($l11 + 716, $l2);
namespace\__storeI32($l11 + 712, $l4);
F682::run($l11, $l7, $l17);
$l14 = (namespace\__loadI64($l11 + 16));
$l20 = (namespace\__loadI64($l11 + 8));
$l2 = (namespace\__loadI32($l11 + 4));
$l4 = (namespace\__loadI32($l11));
if ((((namespace\__loadI64($l11 + 752)) < 1))) { goto B1216; }
namespace\f64(($l11 + 736) & 0xFFFFFFFF);
B1216:
namespace\__storeI64($l11 + 752, $l14);
namespace\__storeI64($l11 + 744, $l20);
namespace\__storeI32($l11 + 740, $l2);
namespace\__storeI32($l11 + 736, $l4);
namespace\__storeF64($l11 + 808, $l10);
namespace\__storeI328($l11 + 816, $l9 & 1);
namespace\__storeI328($l11 + 820, ($l9 >> (3 & 31)) & 1);
namespace\__storeI328($l11 + 819, (int)((($l9 & 4) === 0)));
namespace\__storeI328($l11 + 818, ($l9 >> (1 & 31)) & 1);
F180::run($l0, ($l11 + 544) & 0xFFFFFFFF);
$l18 = 0;
goto B35;
B36:
F688::run(($l11 + 416) & 0xFFFFFFFF);
F181::run(($l11 + 544) & 0xFFFFFFFF);
B35:
if ((((namespace\__loadI32(0 + 1299400)) === 0))) { goto B1238; }
if (((namespace\__loadI32(0 + 1297800)))) { goto B1243; }
namespace\__storeI64(0 + 1297808, $l13);
goto B1242;
B1243:
F55::run($l13);
B1242:
if (($l12)) { goto B1238; }
F56::run();
B1238:
F58::run(($l11 + 320) & 0xFFFFFFFF);
$t354 = namespace\__loadI64(0 + 1299168);
$l14 = (namespace\__loadI64($l11 + 312));
if ((($t354 === $l14))) { goto B1257; }
namespace\__storeI64(0 + 1299168, $l14);
B1257:
$__bloodpdfEngineG0 = ($l11 + 1344) & 0xFFFFFFFF;
return $l18;
}
}
