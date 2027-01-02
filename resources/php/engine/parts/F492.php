<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F492 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22, $l23, $l24, $l25, $l26, $l27, $l28, $l29) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0.0;
$l50 = 0.0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
$l54 = 0;
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l58 = 0.0;
$l59 = 0.0;
$l60 = 0.0;
$l61 = 0.0;
$l62 = 0.0;
$l63 = 0.0;
$l64 = 0.0;
$l65 = 0.0;
$l66 = 0.0;
$l67 = 0.0;
$l68 = 0.0;
$l69 = 0.0;
$l30 = ($__bloodpdfEngineG0 - 15040) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l30;
namespace\__fill($__bloodpdfEngineM, ($l30 + 10544) & 0xFFFFFFFF, 0, 40);
namespace\__zero24($l30 + 10608);
$l31 = (($l3 < (1.0))) ? (1.0) : ((($l3 != $l3)) ? (1.0) : $l3);
$l32 = (($l2 < (1.0))) ? (1.0) : ((($l2 != $l2)) ? (1.0) : $l2);
$l33 = \unpack('q', \pack('e', $l5))[1];
$l34 = \unpack('q', \pack('e', $l4))[1];
$l35 = ($l19 & 0xFFFFFFFF);
$l36 = ($l30 + 10552) & 0xFFFFFFFF;
$l37 = (namespace\__loadI64($l1 + 328));
$l38 = 0;
$l39 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l40 = namespace\__mul32((($l39 & 0xFFFFFFFF)), 608);
$l41 = $l39;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l37 === $l41))) { goto B64; }
$l42 = ((namespace\__loadI32($l1 + 320)) + $l40) & 0xFFFFFFFF;
$l43 = ($l42 + 232) & 0xFFFFFFFF;
$l39 = (namespace\__loadI64($l43));
if ((($l39 === 0))) { goto B70; }
$l44 = ($l42 + 224) & 0xFFFFFFFF;
$t5 = namespace\__loadI32($l44);
F1653::run(($l30 + 10944) & 0xFFFFFFFF, $t5, $l39);
if ((((namespace\__loadI328U($l30 + 10544)) !== 1))) { goto B81; }
F1654::run(($l30 + 10544) & 0xFFFFFFFF);
B81:
namespace\__copy($__bloodpdfEngineM, ($l30 + 10544) & 0xFFFFFFFF, ($l30 + 10944) & 0xFFFFFFFF, 40);
namespace\__copy($__bloodpdfEngineM, ($l30 + 104) & 0xFFFFFFFF, ($l30 + 10544) & 0xFFFFFFFF, 40);
F1655::run(($l30 + 104) & 0xFFFFFFFF, ($l30 + 10544) & 0xFFFFFFFF);
$l45 = (namespace\__loadI328U($l30 + 104));
if ((($l45 === 0))) { goto B91; }
$l39 = (namespace\__loadI64($l36));
namespace\__storeI64($l36, 0);
$l46 = (namespace\__loadI64($l36 + 8));
namespace\__storeI64($l36 + 8, 0);
$l47 = (namespace\__loadI64($l36 + 16));
namespace\__storeI64($l36 + 16, 0);
namespace\__storeI64($l30 + 10600, $l47);
namespace\__storeI64($l30 + 10592, $l46);
namespace\__storeI64($l30 + 10584, $l39);
$t13 = namespace\__loadI328U($l30 + 10576);
$l39 = (F1656::run(($l30 + 10584) & 0xFFFFFFFF, $t13, $l20, $l21, $l22, $l23, $l24, $l25));
if ((((namespace\__loadI64($l30 + 10600)) < 1))) { goto B111; }
namespace\f64(($l30 + 10584) & 0xFFFFFFFF);
B111:
$l46 = (($l39 >> 32) & 4294967295);
$l43 = ((($l39 & 255) === 1)) ? (((($l46 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN))) ? (($l46 & 0xFFFFFFFF)) : 4294967295) : 4294967295;
$l46 = 0;
$l44 = 0;
$l48 = 1098293;
$l39 = 0;
goto B90;
B91:
$t17 = namespace\__loadI32($l44);
$l39 = (namespace\__loadI64($l43));
F1658::run(($l30 + 56) & 0xFFFFFFFF, (($l39 === 0)) ? 1299584 : $t17, $l39, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14);
$l43 = 4294967295;
$l39 = (namespace\__loadI64($l30 + 72));
$l46 = (namespace\__loadI64($l30 + 64));
$l44 = (namespace\__loadI32($l30 + 60));
$l48 = (namespace\__loadI32($l30 + 56));
B90:
namespace\__storeI64($l30 + 10536, $l39);
namespace\__storeI64($l30 + 10528, $l46);
namespace\__storeI32($l30 + 10524, $l44);
namespace\__storeI32($l30 + 10520, $l48);
if ((($l45 === 0))) { goto B69; }
if ((($l43 !== 4294967295))) { goto B69; }
if ((($l39 < 1))) { goto B70; }
namespace\f64(($l30 + 10520) & 0xFFFFFFFF);
B70:
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l40 = ($l40 + 608) & 0xFFFFFFFF;
continue 1;
B69:
break;
}
$l49 = $l4;
$l3 = (namespace\__loadF64($l1 + 504));
if ((($l4 < $l3))) { goto B158; }
$l49 = $l4;
if ((($l3 != $l3))) { goto B158; }
$l49 = $l3;
if ((($l4 != $l3))) { goto B158; }
$l49 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) | $l34)))[1];
B158:
$l44 = (namespace\__loadI328U($l42 + 594));
$l2 = $l3 + $l32;
if ((($l2 > $l5))) { goto B63; }
if ((($l5 != $l5))) { goto B63; }
$l50 = $l5;
if ((($l2 != $l5))) { goto B62; }
$l50 = \unpack('e', \pack('q', ($l33 & (\unpack('q', \pack('e', $l2))[1]))))[1];
goto B62;
B64:
$l43 = ($l30 + 14272) & 0xFFFFFFFF;
$l48 = ((($l30 + 14192) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l51 = ((($l30 + 10632) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l52 = ($l30 + 14408) & 0xFFFFFFFF;
$l53 = ($l30 + 14384) & 0xFFFFFFFF;
$l24 = ((($l30 + 14960) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l22 = ($l30 + 12176) & 0xFFFFFFFF;
$l45 = ($l30 + 12024) & 0xFFFFFFFF;
$l35 = ($l30 + 10800) & 0xFFFFFFFF;
$l20 = ($l30 + 14002) & 0xFFFFFFFF;
$l25 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l25 === $l38))) { goto B202; }
$l40 = (namespace\__loadI32($l30 + 10608));
$l42 = ($l40 + (namespace\__mul32((($l25 & 0xFFFFFFFF)), 160))) & 0xFFFFFFFF;
$l39 = (namespace\__loadI64($l42 + 120));
if ((!(($l39 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B201; }
$l54 = (namespace\__loadI32($l1 + 320));
$l44 = (namespace\__loadI328U($l42 + 153));
$l55 = (int)(($l44 < 2));
if (((namespace\__loadI328U($l42 + 152)))) { goto B217; }
$l2 = (namespace\__loadF64($l42 + 136));
goto B197;
B217:
$l2 = (namespace\__loadF64((($l42 + (($l55) ? 16 : 24)) & 0xFFFFFFFF)));
if ((($l44 === 4))) { goto B197; }
$l41 = 0;
namespace\__zero24($l30 + 10944);
$l56 = 0;
namespace\__storeI328($l30 + 14194, 0);
namespace\__storeI3216($l30 + 14192, 0);
$l57 = ($l40 + 153) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l36 = ($l57 + (namespace\__mul32((($l41 & 0xFFFFFFFF)), 160))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l40 = $l36;
if ((($l38 === $l41))) { goto B240; }
$l36 = ($l40 + 160) & 0xFFFFFFFF;
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
if ((((namespace\__loadI328U($l40)) !== $l44))) { continue 1; }
break;
}
$l40 = ($l40 + 4294967143) & 0xFFFFFFFF;
$l46 = (namespace\__loadI64($l40 + 128));
if ((!(($l46 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B200; }
$l36 = ($l46 & 0xFFFFFFFF);
$t50 = namespace\__loadI328U($l40 + 152);
namespace\__storeI328((((($l30 + 14192) & 0xFFFFFFFF) + $l36) & 0xFFFFFFFF), $t50);
$t51 = namespace\__loadF64($l40 + 136);
namespace\__storeF64((((($l30 + 10944) & 0xFFFFFFFF) + (($l36 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $t51);
$l56 = ((int)(($l46 === 1))) | $l56;
continue 1;
B240:
break;
}
if (((($l56 & 1) === 0))) { goto B268; }
$l5 = (namespace\__loadF64($l30 + 10952));
if ((((namespace\__loadI328U($l30 + 14193)) === 1))) { goto B274; }
$l3 = $l5;
goto B273;
B274:
$l49 = (namespace\__loadF64($l30 + 10944));
$l40 = (namespace\__loadI328U($l30 + 14192));
$l4 = ($l40) ? (0.0) : $l49;
$l58 = (namespace\__loadF64($l30 + 10960));
$l36 = (namespace\__loadI328U($l30 + 14194));
$l3 = ($l36) ? (0.0) : $l58;
if ((($l4 > $l3))) { goto B281; }
if ((($l3 != $l3))) { goto B281; }
if ((($l4 == $l3))) { goto B296; }
$l4 = $l3;
goto B281;
B296:
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l4))[1]))))[1];
B281:
$l49 = ($l40) ? $l49 : (0.0);
$l3 = ($l36) ? $l58 : (0.0);
if ((($l49 > $l3))) { goto B304; }
if ((($l3 != $l3))) { goto B304; }
if ((($l49 == $l3))) { goto B311; }
$l49 = $l3;
goto B304;
B311:
$l49 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l49))[1]))))[1];
B304:
$l3 = $l2;
$l49 = $l5 + ($l49 + $l49);
if (((((int)(($l49 > (0.0)))) === 0))) { goto B320; }
$l3 = namespace\__fdiv(($l2 * $l5), $l49);
B320:
$l5 = $l2 - ($l4 + $l4);
if ((($l3 < $l5))) { goto B326; }
if ((($l5 != $l5))) { goto B326; }
if ((($l3 == $l5))) { goto B332; }
$l3 = $l5;
goto B326;
B332:
$l3 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) | (\unpack('q', \pack('e', $l3))[1]))))[1];
B326:
if (((((int)(($l3 >= (0.0)))) === 0))) { goto B340; }
if ((($l3 != (0.0)))) { goto B273; }
B340:
$l3 = 0.0;
B273:
if ((((namespace\__loadI64($l42 + 128)) !== 1))) { goto B348; }
$l2 = $l3;
goto B197;
B348:
$l2 = ($l2 - $l3) * (0.5);
if (((((int)(($l2 >= (0.0)))) === 0))) { goto B198; }
if ((($l2 != (0.0)))) { goto B197; }
goto B198;
B268:
$t76 = namespace\__loadI64($l42 + 128);
$l41 = (\is_int($v64 = 2 - $t76) ? $v64 : namespace\__sub64(2, $t76));
if ((!(($l41 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B199; }
$l40 = ($l41 & 0xFFFFFFFF);
if (((namespace\__loadI328U((((($l30 + 14192) & 0xFFFFFFFF) + $l40) & 0xFFFFFFFF))))) { goto B366; }
$t80 = namespace\__loadF64((((($l30 + 10944) & 0xFFFFFFFF) + (($l40 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = $l2 - $t80;
if (((((int)(($l2 >= (0.0)))) === 0))) { goto B198; }
if ((($l2 == (0.0)))) { goto B198; }
goto B197;
B366:
$t83 = namespace\__loadF64($l30 + 10944);
$t84 = namespace\__loadF64($l30 + 10960);
$l3 = $t83 + $t84;
if (((((int)(($l3 > (0.0)))) === 0))) { goto B379; }
$t86 = namespace\__loadF64($l42 + 136);
$l2 = namespace\__fdiv(($l2 * $t86), $l3);
goto B197;
B379:
$l2 = $l2 * (0.5);
goto B197;
B202:
$t87 = namespace\__loadI32($l30 + 10608);
$t88 = namespace\__loadI64($l30 + 10624);
F1659::run($t87, $l38, $t88);
if ((((namespace\__loadI328U($l30 + 10544)) !== 1))) { goto B395; }
F1654::run(($l30 + 10544) & 0xFFFFFFFF);
B395:
$__bloodpdfEngineG0 = ($l30 + 15040) & 0xFFFFFFFF;
return;
B201:
namespace\f48(1378629295, 410);
namespace\__trap();
B200:
namespace\f48(1130382839, 41);
namespace\__trap();
B199:
namespace\f45(1130382839, 158);
namespace\__trap();
B198:
$l2 = 0.0;
B197:
$l36 = ($l54 + (namespace\__mul32((($l39 & 0xFFFFFFFF)), 608))) & 0xFFFFFFFF;
$l49 = (namespace\__loadF64($l42 + 16));
$l5 = (namespace\__loadF64($l42 + 88));
$l59 = (namespace\__loadF64($l42 + 72));
$t94 = namespace\__loadF64($l42 + 56);
$t95 = namespace\__loadF64($l42 + 40);
$l40 = (namespace\__loadI328U($l36 + 598));
$l3 = (F1660::run(($l36 + 320) & 0xFFFFFFFF, ($l36 + 368) & 0xFFFFFFFF, ($l36 + 392) & 0xFFFFFFFF, $l49, ((($l55) ? $l2 : $l49) - $l5) - $l59, $t94 + $t95, $l40));
$l58 = (namespace\__loadF64($l42 + 24));
$l55 = $l44 & 254;
$l4 = (namespace\__loadF64($l42 + 64));
$l32 = (namespace\__loadF64($l42 + 80));
$t101 = namespace\__loadF64($l42 + 32);
$t102 = namespace\__loadF64($l42 + 48);
$l2 = (F1660::run(($l36 + 344) & 0xFFFFFFFF, ($l36 + 416) & 0xFFFFFFFF, ($l36 + 440) & 0xFFFFFFFF, $l58, (((($l55 === 2)) ? $l2 : $l58) - $l4) - $l32, $t101 + $t102, $l40));
$l40 = (namespace\__loadI328U($l36 + 594));
if ((($l44 !== 2))) { goto B445; }
$l54 = (int)((($l40 & 11) === 0));
$l44 = 1;
goto B444;
B445:
if (($l44)) { goto B452; }
$l54 = 1;
goto B443;
B452:
$l54 = (int)((($l40 & 11) === 0));
if ((($l44 <= 1))) { goto B443; }
$l40 = $l40 & 255;
$l44 = ((int)(($l40 === 0))) | ((int)(($l40 === 5)));
B444:
$l49 = $l49 - $l3;
$l40 = (namespace\__loadI328U((($l36 + 40) & 0xFFFFFFFF)));
if (((namespace\__loadI328U((($l36 + 88) & 0xFFFFFFFF))))) { goto B469; }
if (($l40 & 255)) { goto B468; }
$l5 = $l49 * (0.5);
goto B467;
B469:
if ((($l44 ^ 1) | ((int)((($l40 & 255) === 0))))) { goto B467; }
B468:
$l5 = $l49 - $l59;
B467:
if ((($l55 !== 2))) { goto B442; }
$t114 = namespace\__loadI64($l42 + 128);
$l4 = $l4 + ((((($l58 - $l2) - $l4) - $l32) * (namespace\__u64tof($t114))) * (0.5));
goto B441;
B443:
$t115 = namespace\__loadI64($l42 + 128);
$l5 = $l5 + ((((($l49 - $l3) - $l5) - $l59) * (namespace\__u64tof($t115))) * (0.5));
B442:
$l49 = $l58 - $l2;
$l40 = (namespace\__loadI328U((($l36 + 64) & 0xFFFFFFFF)));
if (((namespace\__loadI328U((($l36 + 16) & 0xFFFFFFFF))))) { goto B496; }
if (($l40 & 255)) { goto B495; }
$l4 = $l49 * (0.5);
goto B441;
B496:
if ((($l54 ^ 1) | ((int)((($l40 & 255) === 0))))) { goto B441; }
B495:
$l4 = $l49 - $l32;
B441:
namespace\__storeF64($l30 + 10488, $l2);
$t121 = namespace\__loadF64($l42 + 8);
$l32 = $l4 + $t121;
namespace\__storeF64($l30 + 10472, $l32);
$t122 = namespace\__loadF64($l42);
$l59 = $l5 + $t122;
namespace\__storeF64($l30 + 10464, $l59);
namespace\__storeF64($l30 + 10480, $l3);
if (((((int)(($l3 > (0.0)))) === 0))) { goto B518; }
if (((((int)(($l2 > (0.0)))) === 0))) { goto B518; }
F1625::run(($l30 + 14160) & 0xFFFFFFFF, ($l30 + 10464) & 0xFFFFFFFF);
$l4 = (namespace\__loadF64($l30 + 14176));
$l49 = (namespace\__loadF64($l30 + 14184));
F1626::run(($l30 + 14096) & 0xFFFFFFFF, ($l36 + 96) & 0xFFFFFFFF, $l4, $l49);
if ((((namespace\__loadI328U((($l36 + 593) & 0xFFFFFFFF))) === 0))) { goto B529; }
$t129 = namespace\__loadI32($l36 + 590);
F1629::run($l0, ($l30 + 14160) & 0xFFFFFFFF, ($l30 + 14096) & 0xFFFFFFFF, $t129);
B529:
$l55 = ((int)(($l4 > (0.0)))) & ((int)(($l49 > (0.0))));
$l58 = ($l4 + $l4) * $l49;
$l47 = (namespace\__loadI64($l36 + 304));
$l39 = (\is_int($v64 = $l47 + -1) ? $v64 : namespace\__add64($l47, -1));
$l41 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l47 === $l41))) { goto B548; }
$l46 = (\is_int($v64 = $l39 - $l41) ? $v64 : namespace\__sub64($l39, $l41));
if (((($l39 ^ \PHP_INT_MIN) < ($l46 ^ \PHP_INT_MIN)))) { goto B547; }
$l40 = ((namespace\__loadI32($l36 + 296)) + (namespace\__mul32((($l46 & 0xFFFFFFFF)), 472))) & 0xFFFFFFFF;
$l46 = (namespace\__loadI64($l40 + 464));
if (((($l46 & 255) !== 1))) { goto B554; }
F864::run(($l30 + 10944) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, $l45, ($l40 + 304) & 0xFFFFFFFF, 56);
namespace\__copy($__bloodpdfEngineM, $l22, ($l40 + 360) & 0xFFFFFFFF, 48);
$l44 = (namespace\__loadI3216U($l40 + 432));
namespace\__storeI328($l20, (namespace\__loadI328U((($l40 + 434) & 0xFFFFFFFF))));
namespace\__storeI3216($l30 + 14000, $l44);
F1152::run(($l30 + 14960) & 0xFFFFFFFF, (((($l46 >> 32) & 4294967295)) & 0xFFFFFFFF), $l45, $l3, $l2, $l16, $l17);
if ((((namespace\__loadI328U($l30 + 14960)) === 0))) { goto B570; }
F535::run(($l30 + 14192) & 0xFFFFFFFF);
$t140 = namespace\f69($l53, 48, 3105222937);
namespace\__copy($__bloodpdfEngineM, $t140, $l24, 48);
namespace\__storeI32((namespace\f69($l52, 4, 3105222937)), 0);
F1619::run($l0, ($l30 + 14192) & 0xFFFFFFFF, ($l30 + 10464) & 0xFFFFFFFF, ($l30 + 10464) & 0xFFFFFFFF, ($l30 + 14096) & 0xFFFFFFFF, ($l30 + 10944) & 0xFFFFFFFF);
F1661::run(($l30 + 14192) & 0xFFFFFFFF);
B570:
namespace\f888(($l30 + 10944) & 0xFFFFFFFF);
goto B544;
B554:
$l46 = (namespace\__loadI64((($l40 + 456) & 0xFFFFFFFF)));
$t143 = namespace\__loadI64((($l40 + 448) & 0xFFFFFFFF));
if (((((($l46 < -6917529027641081856)) ? (((($l46 >> 56) & 255)) & 31) : $t143) === 0))) { goto B544; }
namespace\__storeI64($l48, 0);
namespace\__storeI64($l48 + 8, 0);
namespace\__storeI64($l43, 0);
namespace\__storeI64($l43 + 8, 0);
namespace\__storeI328($l43 + 16, 0);
namespace\__storeI64($l30 + 14232, 4618441417868443648);
namespace\__storeI64($l30 + 14224, 4622945017495814144);
namespace\__storeI64($l30 + 14216, 4650616558573448069);
namespace\__storeI64($l30 + 14208, 4648447354073241354);
namespace\__storeI64($l30 + 14200, 4622945017495814144);
namespace\__storeI64($l30 + 14192, 4622945017495814144);
namespace\__storeI64($l30 + 14264, 4624971637328130867);
namespace\__storeI64($l30 + 14256, 4624971637328130867);
$l40 = ($l40 + 440) & 0xFFFFFFFF;
$t145 = namespace\__loadI32($l36 + 586);
F1101::run(($l30 + 14960) & 0xFFFFFFFF, $l40, $t145, ($l30 + 14192) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l30 + 14960)) === 0))) { goto B606; }
namespace\__copy($__bloodpdfEngineM, ($l30 + 14888) & 0xFFFFFFFF, $l24, 72);
if ((((int)(((namespace\__loadI328U($l30 + 14954)) !== 0))) & $l55)) { goto B546; }
$l5 = namespace\__fdiv(((namespace\__loadF64($l30 + 14912)) * (3.141592653589793)), (180.0));
$t151 = F212::run($l5);
$t152 = F211::run($l5);
$l5 = ($l4 * (\abs($t151))) + ($l49 * (\abs($t152)));
goto B545;
B606:
namespace\__storeI64($l48, 0);
namespace\__storeI64($l48 + 8, 0);
namespace\__storeI64($l43, 0);
namespace\__storeI64($l43 + 8, 0);
namespace\__storeI328($l43 + 16, 0);
namespace\__storeI64($l30 + 14232, 4618441417868443648);
namespace\__storeI64($l30 + 14224, 4622945017495814144);
namespace\__storeI64($l30 + 14216, 4650616558573448069);
namespace\__storeI64($l30 + 14208, 4648447354073241354);
namespace\__storeI64($l30 + 14200, 4622945017495814144);
namespace\__storeI64($l30 + 14192, 4622945017495814144);
namespace\__storeI64($l30 + 14264, 4624971637328130867);
namespace\__storeI64($l30 + 14256, 4624971637328130867);
F1100::run(($l30 + 10632) & 0xFFFFFFFF, $l40, 4278190080, ($l30 + 14192) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l30 + 10632)) === 0))) { goto B544; }
F1632::run($l0, ($l30 + 14160) & 0xFFFFFFFF, ($l30 + 14096) & 0xFFFFFFFF, $l51);
goto B544;
B548:
namespace\__storeI328($l30 + 14192, 0);
F1662::run($l0, ($l30 + 14160) & 0xFFFFFFFF, ($l30 + 14096) & 0xFFFFFFFF, ($l36 + 488) & 0xFFFFFFFF, ($l36 + 536) & 0xFFFFFFFF, ($l36 + 504) & 0xFFFFFFFF, ($l36 + 520) & 0xFFFFFFFF, 0, ($l30 + 14192) & 0xFFFFFFFF);
goto B518;
B547:
namespace\f45(783496810, 30);
namespace\__trap();
B546:
$t155 = F945::run($l4, $l49);
$l5 = namespace\__fdiv($l58, $t155);
B545:
F948::run(($l30 + 14888) & 0xFFFFFFFF, $l5);
namespace\__copy($__bloodpdfEngineM, $l35, ($l30 + 14888) & 0xFFFFFFFF, 72);
namespace\__copy($__bloodpdfEngineM, ($l30 + 10872) & 0xFFFFFFFF, $l35, 72);
F1631::run($l0, ($l30 + 14160) & 0xFFFFFFFF, ($l30 + 14096) & 0xFFFFFFFF, ($l30 + 10872) & 0xFFFFFFFF);
B544:
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
continue 1;
}
B518:
$l25 = (\is_int($v64 = $l25 + 1) ? $v64 : namespace\__add64($l25, 1));
$l40 = (namespace\__loadI32($l42 + 148));
if ((($l40 === 4294967295))) { goto B661; }
if ((!(($l40 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B661; }
$l5 = 0.0;
$t159 = namespace\__loadF64($l42 + 56);
$t160 = namespace\__loadF64($l42 + 40);
$l3 = ($l3 - $t159) - $t160;
if (((((int)(($l3 >= (0.0)))) === 0))) { goto B669; }
$l5 = $l3;
if ((($l3 != (0.0)))) { goto B669; }
$l5 = 0.0;
B669:
$t163 = namespace\__loadF64($l42 + 32);
$t164 = namespace\__loadF64($l42 + 48);
$l2 = ($l2 - $t163) - $t164;
if (((((int)(($l2 >= (0.0)))) === 0))) { goto B681; }
if ((($l2 != (0.0)))) { goto B680; }
B681:
$l2 = 0.0;
B680:
$l41 = (namespace\__loadI64($l29 + 8));
$l39 = (namespace\__loadI64($l28 + 216));
F657::run(($l30 + 10352) & 0xFFFFFFFF, ($l18 + ((($l40 * 144) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l28, $l29);
$t169 = namespace\__loadF64($l42 + 56);
$l3 = $l59 + $t169;
$l4 = (namespace\__loadF64($l30 + 10368));
$t171 = namespace\__loadI328U($l36 + 596);
$l40 = (1 << ($t171 & 31)) & 0xFFFFFFFF;
if (($l40 & 25)) { goto B701; }
if (($l40 & 36)) { goto B706; }
$l3 = (($l5 > $l4)) ? ($l3 + (($l5 - $l4) * (0.5))) : $l3;
goto B701;
B706:
$l3 = (($l5 > $l4)) ? ($l3 + ($l5 - $l4)) : $l3;
B701:
$t174 = namespace\__loadF64($l30 + 10376);
$l4 = $l2 - $t174;
$t175 = namespace\__loadF64($l42 + 32);
$l5 = $l32 + $t175;
$l2 = 0.0;
$t177 = ((namespace\__loadI328U($l36 + 597)) + 4294967295) & 0xFFFFFFFF;
if ($t177 === 0) { goto B719; } elseif ($t177 === 1) { goto B720; } elseif ($t177 === 2) { goto B720; } elseif ($t177 === 3) { goto B721; } else { goto B720; }
B721:
$l2 = $l4;
goto B719;
B720:
$l2 = $l4 * (0.5);
B719:
$t178 = namespace\__loadF64($l30 + 10352);
$t179 = namespace\__loadF64($l30 + 10360);
F612::run(($l30 + 10352) & 0xFFFFFFFF, $l3 - $t178, ($l5 + $l2) - $t179, $l28, $l29);
namespace\__storeI64($l30 + 152, 0);
namespace\__storeI64($l30 + 144, 0);
namespace\__storeI64($l30 + 168, -4616189618054758400);
namespace\__storeI64($l30 + 160, -4616189618054758400);
F775::run($l0, ($l30 + 10352) & 0xFFFFFFFF, $l26, $l27, $l28, $l29, $l15, $l16, $l17, ($l30 + 144) & 0xFFFFFFFF);
F780::run($l28, $l39);
F494::run($l29, $l41);
continue 1;
B661:
$l40 = ($l42 + 96) & 0xFFFFFFFF;
$l41 = (namespace\__loadI64((($l42 + 112) & 0xFFFFFFFF)));
$t181 = namespace\__loadI64((($l42 + 104) & 0xFFFFFFFF));
if (((((($l41 < -6917529027641081856)) ? (((($l41 >> 56) & 255)) & 31) : $t181) === 0))) { continue 1; }
if ((((namespace\__loadF64($l36 + 552)) <= (0.0)))) { continue 1; }
$l44 = (namespace\__loadI32($l42 + 144));
F1663::run(($l30 + 10944) & 0xFFFFFFFF, $l36);
namespace\__copy($__bloodpdfEngineM, ($l30 + 7200) & 0xFFFFFFFF, ($l30 + 10944) & 0xFFFFFFFF, 3152);
$l5 = 0.0;
$t186 = namespace\__loadF64($l42 + 56);
$t187 = namespace\__loadF64($l42 + 40);
$l3 = ($l3 - $t186) - $t187;
if (((((int)(($l3 >= (0.0)))) === 0))) { goto B757; }
$l5 = $l3;
if ((($l3 != (0.0)))) { goto B757; }
$l5 = 0.0;
B757:
$t190 = namespace\__loadF64($l42 + 32);
$t191 = namespace\__loadF64($l42 + 48);
$l3 = ($l2 - $t190) - $t191;
if (((((int)(($l3 >= (0.0)))) === 0))) { goto B769; }
if ((($l3 != (0.0)))) { goto B768; }
B769:
$l3 = 0.0;
B768:
$t194 = namespace\__loadF64($l36 + 552);
F1664::run(($l30 + 7176) & 0xFFFFFFFF, $l15, $l44, $l40, $t194, $l5, ($l30 + 7200) & 0xFFFFFFFF);
$l4 = (F1240::run($l15, $l44, ($l30 + 7200) & 0xFFFFFFFF));
namespace\f888(($l30 + 7200) & 0xFFFFFFFF);
$t196 = namespace\__loadF64($l36 + 552);
$l2 = (F110::run($l15, $l44, $t196));
$t198 = namespace\__loadF64($l36 + 552);
$l49 = (F111::run($l15, $l44, $t198));
$t200 = namespace\__loadI64($l15 + 32);
$l55 = ((int)(($l44 > 13))) & ((int)(namespace\__ltu64(((($l44 + 4294967282) & 0xFFFFFFFF)), $t200)));
F135::run(($l30 + 24) & 0xFFFFFFFF, $l55, $l4, $l2, -$l49);
$l39 = (namespace\__loadI64($l30 + 7184));
$l58 = $l3 - ($l4 * (namespace\__u64tof($l39)));
$l3 = 0.0;
$l49 = (namespace\__loadF64($l30 + 24));
$t204 = ((namespace\__loadI328U($l36 + 597)) + 4294967295) & 0xFFFFFFFF;
if ($t204 === 0) { goto B800; } elseif ($t204 === 1) { goto B801; } elseif ($t204 === 2) { goto B801; } elseif ($t204 === 3) { goto B802; } else { goto B801; }
B802:
$l3 = $l58;
goto B800;
B801:
$l3 = $l58 * (0.5);
B800:
$t205 = namespace\__loadF64($l42 + 32);
$l3 = $l49 + ($l2 + ($l3 + ($l32 + $t205)));
$l2 = $l3;
if ((($l55 === 0))) { goto B815; }
$l2 = (namespace\f1665($l3));
B815:
if ((($l39 === 1))) { goto B822; }
$l54 = (namespace\__loadI32($l30 + 7176));
goto B821;
B822:
$l54 = (namespace\__loadI32($l30 + 7176));
$t211 = namespace\__loadI64($l36 + 232);
if ((($l55 ^ 1) | ((int)((($t211 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))))) { goto B821; }
if ((((namespace\__loadF64($l54 + 32)) != (0.0)))) { goto B821; }
$t215 = namespace\__loadI64($l30 + 7192);
F1666::run($l54, 1, $t215);
$l39 = 0;
namespace\__zero24($l30 + 7152);
namespace\__storeI64($l30 + 7128, 0);
namespace\__storeI64($l30 + 7136, 0);
namespace\__storeI64($l30 + 7144, 0);
$l47 = (namespace\__loadI64($l36 + 232));
$l4 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l40 = namespace\__mul32((($l39 & 0xFFFFFFFF)), 112);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l47 === $l39))) { goto B852; }
$t218 = namespace\__loadI32($l36 + 224);
$t219 = namespace\__loadI64($l36 + 232);
F1658::run($l30, (($t219 === 0)) ? 1299584 : (($t218 + $l40) & 0xFFFFFFFF), 1, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14);
$l41 = (namespace\__loadI64($l30 + 16));
namespace\__storeI64($l30 + 7120, $l41);
$l46 = (namespace\__loadI64($l30 + 8));
namespace\__storeI64($l30 + 7112, $l46);
namespace\__storeI64($l30 + 7104, (namespace\__loadI64($l30)));
if (((((($l41 < -6917529027641081856)) ? (((($l41 >> 56) & 255)) & 31) : $l46) !== 0))) { goto B868; }
if ((($l41 < 1))) { goto B871; }
namespace\f64(($l30 + 7104) & 0xFFFFFFFF);
B871:
$l39 = (\is_int($v64 = $l39 + 1) ? $v64 : namespace\__add64($l39, 1));
$l40 = ($l40 + 112) & 0xFFFFFFFF;
continue 1;
B868:
break;
}
$l39 = (\is_int($v64 = $l39 + 1) ? $v64 : namespace\__add64($l39, 1));
$t225 = namespace\__loadF64($l36 + 552);
$t226 = namespace\__loadF64($l36 + 568);
$t227 = namespace\__loadI328U($l36 + 599);
$t228 = namespace\__loadI328U($l36 + 600);
$l3 = (F1250::run($l15, $l44, ($l30 + 7104) & 0xFFFFFFFF, $t225, $t226, $t227, $t228));
$l40 = (namespace\f69(($l30 + 7152) & 0xFFFFFFFF, 24, 2757258591));
namespace\__storeI64($l40 + 16, (namespace\__loadI64($l30 + 7120)));
namespace\__storeI64($l40 + 8, (namespace\__loadI64($l30 + 7112)));
namespace\__storeI64($l40, (namespace\__loadI64($l30 + 7104)));
$t234 = namespace\f69(($l30 + 7128) & 0xFFFFFFFF, 8, 2757258591);
$l3 = (($l3 <= (0.0))) ? $l3 : ((\ceil((($l3 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
namespace\__storeF64($t234, $l3);
$l4 = $l4 + $l3;
continue 1;
B852:
break;
}
$t235 = namespace\__loadF64($l42 + 56);
$l3 = $l59 + $t235;
$t236 = namespace\__loadI328U($l36 + 596);
$l40 = (1 << ($t236 & 31)) & 0xFFFFFFFF;
if (($l40 & 25)) { goto B907; }
if (($l40 & 36)) { goto B912; }
$l3 = (($l5 > $l4)) ? ($l3 + (($l5 - $l4) * (0.5))) : $l3;
goto B907;
B912:
$l3 = (($l5 > $l4)) ? ($l3 + ($l5 - $l4)) : $l3;
B907:
$l55 = ($l36 + 586) & 0xFFFFFFFF;
$l41 = 0;
$l46 = (namespace\__loadI64($l30 + 7136));
$l39 = (namespace\__loadI64($l30 + 7160));
$l54 = (namespace\__loadI32($l30 + 7152));
$l40 = $l54;
$l56 = (namespace\__loadI32($l30 + 7128));
$l42 = $l56;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l39 === $l41))) { goto B935; }
$t244 = namespace\__loadF64($l36 + 552);
$t245 = namespace\__loadF64($l36 + 568);
$t246 = namespace\__loadI328U($l36 + 599);
$t247 = namespace\__loadI328U($l36 + 600);
F1307::run(($l30 + 6792) & 0xFFFFFFFF, $l15, $l44, $l40, $t244, $l55, $l3, $l2, $t245, 0.0, $t246, $t247);
F1667::run($l15, ($l30 + 6792) & 0xFFFFFFFF);
F1481::run($l0, ($l30 + 6792) & 0xFFFFFFFF);
if ((($l46 !== $l41))) { goto B934; }
namespace\f48(1378629295, 806);
namespace\__trap();
B935:
if ((((namespace\__loadI64($l30 + 7144)) === 0))) { goto B950; }
namespace\f80($l56);
B950:
$t251 = namespace\__loadI64($l30 + 7168);
namespace\f315($l54, $l39, $t251);
continue 2;
B934:
$l40 = ($l40 + 24) & 0xFFFFFFFF;
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$t252 = namespace\__loadF64($l42);
$l3 = $l3 + $t252;
$l42 = ($l42 + 8) & 0xFFFFFFFF;
continue 1;
}
B821:
$l57 = ($l36 + 586) & 0xFFFFFFFF;
$l46 = (namespace\__loadI64($l30 + 7192));
$l41 = $l39;
$l40 = $l54;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B973; }
$t255 = namespace\__loadF64($l42 + 56);
$l2 = $l59 + $t255;
$l49 = (namespace\__loadF64((($l40 + 24) & 0xFFFFFFFF)));
$t257 = namespace\__loadI328U($l36 + 596);
$l56 = (1 << ($t257 & 31)) & 0xFFFFFFFF;
if (($l56 & 25)) { goto B982; }
if (($l56 & 36)) { goto B987; }
$l2 = (($l5 > $l49)) ? ($l2 + (($l5 - $l49) * (0.5))) : $l2;
goto B982;
B987:
$l2 = (($l5 > $l49)) ? ($l2 + ($l5 - $l49)) : $l2;
B982:
$l58 = (namespace\__loadF64($l36 + 552));
$l49 = $l3;
if ((($l55 === 0))) { goto B998; }
$l49 = (namespace\f1665($l3));
B998:
$t263 = namespace\__loadF64($l36 + 568);
$t264 = namespace\__loadF64((($l40 + 32) & 0xFFFFFFFF));
$t265 = namespace\__loadI328U($l36 + 599);
$t266 = namespace\__loadI328U($l36 + 600);
F1307::run(($l30 + 6480) & 0xFFFFFFFF, $l15, $l44, $l40, $l58, $l57, $l2, $l49, $t263, $t264, $t265, $t266);
F1667::run($l15, ($l30 + 6480) & 0xFFFFFFFF);
F1481::run($l0, ($l30 + 6480) & 0xFFFFFFFF);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l40 = ($l40 + 48) & 0xFFFFFFFF;
$l3 = $l4 + $l3;
continue 1;
}
B973:
F1666::run($l54, $l39, $l46);
continue 1;
}
B63:
$l50 = $l2;
B62:
$l60 = (namespace\__loadF64($l1 + 496));
$l61 = (namespace\__loadF64($l1 + 488));
$l46 = 0;
$l40 = 0;
$l58 = 0.0;
$l62 = (namespace\__loadF64($l1 + 480));
$l2 = $l62;
$l59 = 0.0;
$l45 = 4;
$t270 = $l44;
if ($t270 === 0) { goto B1035; } elseif ($t270 === 1) { goto B1049; } elseif ($t270 === 2) { goto B1047; } elseif ($t270 === 3) { goto B1045; } elseif ($t270 === 4) { goto B1052; } elseif ($t270 === 5) { goto B1051; } elseif ($t270 === 6) { goto B1048; } elseif ($t270 === 7) { goto B1046; } elseif ($t270 === 8) { goto B1044; } elseif ($t270 === 9) { goto B1050; } elseif ($t270 === 10) { goto B1041; } elseif ($t270 === 11) { goto B1041; } elseif ($t270 === 12) { goto B1041; } elseif ($t270 === 13) { goto B1042; } elseif ($t270 === 14) { goto B1042; } elseif ($t270 === 15) { goto B1042; } else { goto B1035; }
B1052:
$l2 = $l62;
goto B1037;
B1051:
$l58 = (namespace\__loadF64($l1 + 472)) - $l60;
$l2 = $l60;
$l59 = 0.0;
goto B1036;
B1050:
$l58 = (namespace\__loadF64($l1 + 472)) - $l60;
$l2 = $l60;
goto B1037;
B1049:
$l3 = 1.0;
$l45 = 0;
$l40 = 1;
$l50 = $l50 - $l49;
if ((($l50 < (1.0)))) { goto B1039; }
if ((($l50 != $l50))) { goto B1039; }
if ((($l50 == (1.0)))) { goto B1039; }
$l2 = $l62;
$l59 = $l49;
$l3 = $l50;
goto B1035;
B1048:
$l58 = (namespace\__loadF64($l1 + 472)) - $l60;
$l40 = 1;
$l3 = $l50 - $l49;
if ((($l3 < (1.0)))) { goto B1040; }
if ((($l3 != $l3))) { goto B1040; }
if ((($l3 == (1.0)))) { goto B1043; }
goto B1038;
B1047:
$l3 = 1.0;
$l46 = 1;
$l45 = 0;
$l40 = 1;
$l50 = $l50 - $l49;
if ((($l50 < (1.0)))) { goto B1039; }
if ((($l50 != $l50))) { goto B1039; }
if ((($l50 == (1.0)))) { goto B1039; }
$l2 = $l62;
$l59 = $l49;
$l3 = $l50;
goto B1035;
B1046:
$l58 = (namespace\__loadF64($l1 + 472)) - $l60;
$l46 = 1;
$l40 = 1;
$l3 = $l50 - $l49;
if ((($l3 < (1.0)))) { goto B1040; }
if ((($l3 != $l3))) { goto B1040; }
if ((($l3 != (1.0)))) { goto B1038; }
goto B1043;
B1045:
$l3 = 1.0;
$l46 = 2;
$l45 = 0;
$l40 = 1;
$l50 = $l50 - $l49;
if ((($l50 < (1.0)))) { goto B1039; }
if ((($l50 != $l50))) { goto B1039; }
if ((($l50 == (1.0)))) { goto B1039; }
$l2 = $l62;
$l59 = $l49;
$l3 = $l50;
goto B1035;
B1044:
$l58 = (namespace\__loadF64($l1 + 472)) - $l60;
$l46 = 2;
$l40 = 1;
$l3 = $l50 - $l49;
if ((($l3 < (1.0)))) { goto B1040; }
if ((($l3 != $l3))) { goto B1040; }
if ((($l3 != (1.0)))) { goto B1038; }
B1043:
$l40 = 1;
goto B1040;
B1042:
$l3 = $l61;
$l58 = $l50;
B1041:
$l59 = $l58;
$l45 = 0;
$l40 = 1;
$l2 = $l31;
$l58 = $l62;
$t294 = ($l44 + 4294967295) & 0xFFFFFFFF;
if ($t294 === 0) { goto B1035; } elseif ($t294 === 1) { goto B1178; } elseif ($t294 === 2) { goto B1177; } elseif ($t294 === 3) { goto B1168; } elseif ($t294 === 4) { goto B1168; } elseif ($t294 === 5) { goto B1174; } elseif ($t294 === 6) { goto B1176; } elseif ($t294 === 7) { goto B1175; } elseif ($t294 === 8) { goto B1168; } elseif ($t294 === 9) { goto B1167; } elseif ($t294 === 10) { goto B1173; } elseif ($t294 === 11) { goto B1172; } elseif ($t294 === 12) { goto B1169; } elseif ($t294 === 13) { goto B1171; } elseif ($t294 === 14) { goto B1170; } else { goto B1168; }
B1178:
$l46 = 1;
goto B1165;
B1177:
$l46 = 2;
goto B1165;
B1176:
$l46 = 1;
goto B1174;
B1175:
$l46 = 2;
B1174:
$l40 = 1;
$l2 = $l31;
$l58 = $l62;
$l45 = 1;
goto B1035;
B1173:
$l46 = 1;
goto B1167;
B1172:
$l46 = 2;
goto B1167;
B1171:
$l46 = 1;
goto B1169;
B1170:
$l46 = 2;
B1169:
$l45 = 3;
goto B1166;
B1168:
$l40 = 0;
$l2 = $l31;
$l58 = $l62;
goto B1036;
B1167:
$l45 = 2;
B1166:
$l40 = 0;
B1165:
$l2 = $l31;
$l58 = $l62;
goto B1035;
B1040:
$l2 = $l60;
$l59 = $l49;
$l3 = 1.0;
$l45 = 1;
goto B1035;
B1039:
$l2 = $l62;
$l59 = $l49;
goto B1035;
B1038:
$l40 = 1;
$l2 = $l60;
$l59 = $l49;
$l45 = 1;
goto B1035;
B1037:
$l59 = $l50;
$l3 = $l61;
B1036:
$l45 = 4;
B1035:
$l50 = (namespace\f245($l42, $l2));
$l62 = (namespace\f245(($l42 + 24) & 0xFFFFFFFF, $l3));
$l60 = (namespace\f245(($l42 + 48) & 0xFFFFFFFF, $l2));
$l61 = (namespace\f245(($l42 + 72) & 0xFFFFFFFF, $l3));
$t299 = namespace\__loadF64($l42 + 160);
$t300 = namespace\__loadF64($l42 + 192);
$l49 = $t299 + (($l2 * $t300) * (0.01));
$t301 = namespace\__loadF64($l42 + 488);
$t302 = namespace\__loadI328U((($l42 + 500) & 0xFFFFFFFF));
$l63 = (F687::run($t301, $t302));
$t304 = namespace\__loadF64($l42 + 168);
$t305 = namespace\__loadF64($l42 + 200);
$l64 = $t304 + (($l3 * $t305) * (0.01));
$t306 = namespace\__loadF64($l42 + 536);
$t307 = namespace\__loadI328U((($l42 + 548) & 0xFFFFFFFF));
$l65 = (F687::run($t306, $t307));
$t309 = namespace\__loadF64($l42 + 176);
$t310 = namespace\__loadF64($l42 + 208);
$l66 = $t309 + (($l2 * $t310) * (0.01));
$t311 = namespace\__loadF64($l42 + 504);
$t312 = namespace\__loadI328U((($l42 + 516) & 0xFFFFFFFF));
$l67 = (F687::run($t311, $t312));
$t314 = namespace\__loadF64($l42 + 184);
$t315 = namespace\__loadF64($l42 + 216);
$l68 = $t314 + (($l3 * $t315) * (0.01));
$t316 = namespace\__loadF64($l42 + 520);
$t317 = namespace\__loadI328U((($l42 + 532) & 0xFFFFFFFF));
$l69 = (F687::run($t316, $t317));
$l39 = (namespace\__loadI64((($l42 + 472) & 0xFFFFFFFF)));
if ((($l39 !== 0))) { goto B1284; }
$l39 = (namespace\__loadI64($l42 + 288));
namespace\__storeI64($l30 + 96, $l39);
namespace\__storeI64($l30 + 88, (namespace\__loadI64($l42 + 280)));
namespace\__storeI64($l30 + 80, (namespace\__loadI64($l42 + 272)));
if ((($l39 > 0))) { goto B1297; }
if ((($l39 !== -5764607523034234880))) { goto B1296; }
B1297:
namespace\f115(($l30 + 80) & 0xFFFFFFFF);
B1296:
namespace\f70(($l30 + 40) & 0xFFFFFFFF, 0, 0, 0, 24, 2757258591);
$l39 = (namespace\__loadI64($l30 + 48));
$l48 = (namespace\__loadI32($l30 + 40));
namespace\__storeI64($l48 + 16, (namespace\__loadI64($l30 + 96)));
namespace\__storeI64($l48 + 8, (namespace\__loadI64($l30 + 88)));
namespace\__storeI64($l48, (namespace\__loadI64($l30 + 80)));
$t331 = namespace\__loadI3216U($l42 + 584);
$t332 = namespace\__loadI328U($l42 + 595);
$l44 = (F1239::run($l15, $l48, 1, $t331, $t332, 100.0));
namespace\f315($l48, 1, $l39);
goto B1283;
B1284:
$t334 = namespace\__loadI32($l42 + 464);
$t335 = namespace\__loadI3216U($l42 + 584);
$t336 = namespace\__loadI328U($l42 + 595);
$l44 = (F1239::run($l15, $t334, $l39, $t335, $t336, 100.0));
B1283:
$l63 = $l63 + $l49;
$l64 = $l65 + $l64;
$l65 = $l67 + $l66;
$l66 = $l69 + $l68;
$l52 = (namespace\__loadI328U($l42 + 598));
if ((($l40 === 0))) { goto B1343; }
$l55 = ($l42 + 320) & 0xFFFFFFFF;
$l40 = (namespace\__loadI328U((($l42 + 336) & 0xFFFFFFFF)));
$l53 = (int)(($l40 === 0));
if ((($l43 === 4294967295))) { goto B1342; }
if ((($l43 >= $l35))) { goto B1335; }
$l49 = $l64 + $l66;
$t343 = namespace\__loadF64((($l18 + ((($l43 * 144) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 16);
$t344 = F1660::run($l55, ($l42 + 368) & 0xFFFFFFFF, ($l42 + 392) & 0xFFFFFFFF, $l3, $l49 + $t343, $l49, (int)((($l52 & 255) !== 0)));
$l49 = $l62 + ($l61 + $t344);
goto B1336;
B1343:
$l40 = ($l42 + 344) & 0xFFFFFFFF;
$l53 = (int)(((namespace\__loadI328U((($l42 + 360) & 0xFFFFFFFF))) === 0));
if ((($l43 === 4294967295))) { goto B1341; }
if ((($l43 >= $l35))) { goto B1335; }
$l49 = $l63 + $l65;
$t348 = namespace\__loadF64((($l18 + ((($l43 * 144) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24);
$t349 = F1660::run($l40, ($l42 + 416) & 0xFFFFFFFF, ($l42 + 440) & 0xFFFFFFFF, $l2, $l49 + $t348, $l49, (int)((($l52 & 255) !== 0)));
$l49 = $l60 + ($l50 + $t349);
goto B1336;
B1342:
$l67 = 0.0;
if (($l40)) { goto B1339; }
$l39 = (namespace\__loadI64($l30 + 10536));
$t352 = namespace\__loadI64($l30 + 10528);
if (((((($l39 < -6917529027641081856)) ? (((($l39 >> 56) & 255)) & 31) : $t352) === 0))) { goto B1339; }
$l49 = (namespace\__loadF64($l42 + 552));
F1663::run(($l30 + 10944) & 0xFFFFFFFF, $l42);
namespace\__copy($__bloodpdfEngineM, ($l30 + 3328) & 0xFFFFFFFF, ($l30 + 10944) & 0xFFFFFFFF, 3152);
F1664::run(($l30 + 10496) & 0xFFFFFFFF, $l15, $l44, ($l30 + 10520) & 0xFFFFFFFF, $l49, 1000000000000.0, ($l30 + 3328) & 0xFFFFFFFF);
namespace\f888(($l30 + 3328) & 0xFFFFFFFF);
$l51 = (namespace\__loadI32($l30 + 10496));
$l54 = ($l51 + 24) & 0xFFFFFFFF;
$l67 = 0.0;
$l39 = 0;
$l47 = (namespace\__loadI64($l30 + 10504));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l40 = ($l54 + (namespace\__mul32((($l39 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l47 === $l39))) { goto B1340; }
$l39 = (\is_int($v64 = $l39 + 1) ? $v64 : namespace\__add64($l39, 1));
$l49 = (namespace\__loadF64($l40));
$l48 = ($l40 + 48) & 0xFFFFFFFF;
$l40 = $l48;
if ((($l67 > $l49))) { continue 1; }
$l40 = $l48;
if ((($l49 != $l49))) { continue 1; }
break;
}
$l67 = (($l67 == $l49)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l49))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1]) : $l49;
continue 1;
}
B1341:
$l49 = $l63 + $l65;
$l39 = (namespace\__loadI64($l30 + 10536));
$t362 = namespace\__loadI64($l30 + 10528);
if (((((int)((((($l39 < -6917529027641081856)) ? (((($l39 >> 56) & 255)) & 31) : $t362) === 0))) === 0))) { goto B1338; }
$l67 = 0.0;
goto B1337;
B1340:
$t364 = namespace\__loadI64($l30 + 10512);
F1666::run($l51, $l47, $t364);
B1339:
$l49 = $l64 + $l66;
$t365 = F1660::run($l55, ($l42 + 368) & 0xFFFFFFFF, ($l42 + 392) & 0xFFFFFFFF, $l3, $l49 + $l67, $l49, (int)((($l52 & 255) !== 0)));
$l49 = $l62 + ($l61 + $t365);
goto B1336;
B1338:
F1663::run(($l30 + 176) & 0xFFFFFFFF, $l42);
$l67 = (F1240::run($l15, $l44, ($l30 + 176) & 0xFFFFFFFF));
namespace\f888(($l30 + 176) & 0xFFFFFFFF);
B1337:
$t367 = F1660::run($l40, ($l42 + 416) & 0xFFFFFFFF, ($l42 + 440) & 0xFFFFFFFF, $l2, $l49 + $l67, $l49, (int)((($l52 & 255) !== 0)));
$l49 = $l60 + ($l50 + $t367);
B1336:
$l39 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l40 = (F1649::run(($l30 + 10608) & 0xFFFFFFFF, 160, 2757258591));
namespace\__storeI328($l40 + 153, $l45);
namespace\__storeI64($l40 + 120, $l41);
namespace\__storeI64($l40 + 128, $l46);
namespace\__storeI32($l40 + 144, $l44);
namespace\__storeF64($l40 + 88, $l61);
namespace\__storeF64($l40 + 80, $l60);
namespace\__storeF64($l40 + 72, $l62);
namespace\__storeF64($l40 + 64, $l50);
namespace\__storeF64($l40 + 56, $l66);
namespace\__storeF64($l40 + 48, $l65);
namespace\__storeF64($l40 + 40, $l64);
namespace\__storeF64($l40 + 32, $l63);
namespace\__storeF64($l40 + 24, $l2);
namespace\__storeI64($l40 + 112, (namespace\__loadI64($l30 + 10536)));
namespace\__storeI64($l40 + 104, (namespace\__loadI64($l30 + 10528)));
namespace\__storeI64($l40 + 96, (namespace\__loadI64($l30 + 10520)));
namespace\__storeF64($l40 + 16, $l3);
namespace\__storeF64($l40 + 8, $l58);
namespace\__storeF64($l40, $l59);
namespace\__storeI328($l40 + 152, $l53);
namespace\__storeF64($l40 + 136, $l49);
namespace\__storeI32($l40 + 148, $l43);
$t372 = namespace\__loadI64($l30 + 10616);
$l38 = (\is_int($v64 = $t372 + 1) ? $v64 : namespace\__add64($t372, 1));
namespace\__storeI64($l30 + 10616, $l38);
continue 1;
B1335:
break;
}
namespace\f48(1378629295, 234);
namespace\__trap();
}
}
