<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F521 {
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
$l58 = 0;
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
$l70 = 0.0;
$l30 = ($__bloodpdfEngineG0 - 14992) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l30;
namespace\__fill($__bloodpdfEngineM, ($l30 + 10464) & 0xFFFFFFFF, 0, 40);
namespace\__zero24($l30 + 10528);
$l31 = (($l3 < (1.0))) ? (1.0) : ((($l3 != $l3)) ? (1.0) : $l3);
$l32 = (($l2 < (1.0))) ? (1.0) : ((($l2 != $l2)) ? (1.0) : $l2);
$l33 = \unpack('q', \pack('e', $l5))[1];
$l34 = \unpack('q', \pack('e', $l4))[1];
$l35 = ($l19 & 0xFFFFFFFF);
$l36 = ($l30 + 10472) & 0xFFFFFFFF;
$l37 = (namespace\__loadI64($l1 + 328));
$l38 = 0;
$l39 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l40 = namespace\__mul32((($l39 & 0xFFFFFFFF)), 608);
$l41 = $l39;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l37 === $l41))) { goto B65; }
$l42 = ((namespace\__loadI32($l1 + 320)) + $l40) & 0xFFFFFFFF;
$l43 = ($l42 + 232) & 0xFFFFFFFF;
$l39 = (namespace\__loadI64($l43));
if ((($l39 === 0))) { goto B71; }
$l44 = ($l42 + 224) & 0xFFFFFFFF;
$t5 = namespace\__loadI32($l44);
F1576::run(($l30 + 10864) & 0xFFFFFFFF, $t5, $l39);
if ((((namespace\__loadI328U($l30 + 10464)) !== 1))) { goto B82; }
F1577::run(($l30 + 10464) & 0xFFFFFFFF);
B82:
namespace\__copy($__bloodpdfEngineM, ($l30 + 10464) & 0xFFFFFFFF, ($l30 + 10864) & 0xFFFFFFFF, 40);
namespace\__copy($__bloodpdfEngineM, ($l30 + 104) & 0xFFFFFFFF, ($l30 + 10464) & 0xFFFFFFFF, 40);
F1578::run(($l30 + 104) & 0xFFFFFFFF, ($l30 + 10464) & 0xFFFFFFFF);
$l45 = (namespace\__loadI328U($l30 + 104));
if ((($l45 === 0))) { goto B92; }
$l39 = (namespace\__loadI64($l36));
namespace\__storeI64($l36, 0);
$l46 = (namespace\__loadI64($l36 + 8));
namespace\__storeI64($l36 + 8, 0);
$l47 = (namespace\__loadI64($l36 + 16));
namespace\__storeI64($l36 + 16, 0);
namespace\__storeI64($l30 + 10520, $l47);
namespace\__storeI64($l30 + 10512, $l46);
namespace\__storeI64($l30 + 10504, $l39);
$t13 = namespace\__loadI328U($l30 + 10496);
$l39 = (F1579::run(($l30 + 10504) & 0xFFFFFFFF, $t13, $l20, $l21, $l22, $l23, $l24, $l25));
if ((((namespace\__loadI64($l30 + 10520)) < 1))) { goto B112; }
namespace\f64(($l30 + 10504) & 0xFFFFFFFF);
B112:
$l46 = (($l39 >> 32) & 4294967295);
$l43 = ((($l39 & 255) === 1)) ? (((($l46 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN))) ? (($l46 & 0xFFFFFFFF)) : 4294967295) : 4294967295;
$l46 = 0;
$l44 = 0;
$l48 = 1097744;
$l39 = 0;
goto B91;
B92:
$t17 = namespace\__loadI32($l44);
$l39 = (namespace\__loadI64($l43));
F1581::run(($l30 + 56) & 0xFFFFFFFF, (($l39 === 0)) ? 1299072 : $t17, $l39, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14);
$l43 = 4294967295;
$l39 = (namespace\__loadI64($l30 + 72));
$l46 = (namespace\__loadI64($l30 + 64));
$l44 = (namespace\__loadI32($l30 + 60));
$l48 = (namespace\__loadI32($l30 + 56));
B91:
namespace\__storeI64($l30 + 10456, $l39);
namespace\__storeI64($l30 + 10448, $l46);
namespace\__storeI32($l30 + 10444, $l44);
namespace\__storeI32($l30 + 10440, $l48);
if ((($l45 === 0))) { goto B70; }
if ((($l43 !== 4294967295))) { goto B70; }
if ((($l39 < 1))) { goto B71; }
namespace\f64(($l30 + 10440) & 0xFFFFFFFF);
B71:
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l40 = ($l40 + 608) & 0xFFFFFFFF;
continue 1;
B70:
break;
}
$l49 = $l4;
$l3 = (namespace\__loadF64($l1 + 504));
if ((($l4 < $l3))) { goto B159; }
$l49 = $l4;
if ((($l3 != $l3))) { goto B159; }
$l49 = $l3;
if ((($l4 != $l3))) { goto B159; }
$l49 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) | $l34)))[1];
B159:
$l44 = (namespace\__loadI328U($l42 + 594));
$l2 = $l3 + $l32;
if ((($l2 > $l5))) { goto B64; }
if ((($l5 != $l5))) { goto B64; }
$l50 = $l5;
if ((($l2 != $l5))) { goto B63; }
$l50 = \unpack('e', \pack('q', ($l33 & (\unpack('q', \pack('e', $l2))[1]))))[1];
goto B63;
B65:
$l43 = ($l30 + 14168) & 0xFFFFFFFF;
$l48 = ((($l30 + 14088) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l51 = ((($l30 + 10552) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l35 = ($l30 + 14304) & 0xFFFFFFFF;
$l52 = ($l30 + 14280) & 0xFFFFFFFF;
$l53 = ((($l30 + 14784) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l24 = ($l30 + 12096) & 0xFFFFFFFF;
$l45 = ($l30 + 11944) & 0xFFFFFFFF;
$l20 = ($l30 + 10720) & 0xFFFFFFFF;
$l54 = ((($l30 + 14912) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l22 = ($l30 + 13898) & 0xFFFFFFFF;
$l25 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l25 === $l38))) { goto B205; }
$l40 = (namespace\__loadI32($l30 + 10528));
$l42 = ($l40 + (namespace\__mul32((($l25 & 0xFFFFFFFF)), 160))) & 0xFFFFFFFF;
$l39 = (namespace\__loadI64($l42 + 120));
if ((!(($l39 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B204; }
$l55 = (namespace\__loadI32($l1 + 320));
$l44 = (namespace\__loadI328U($l42 + 153));
$l56 = (int)(($l44 < 2));
if (((namespace\__loadI328U($l42 + 152)))) { goto B221; }
$l2 = (namespace\__loadF64($l42 + 136));
goto B220;
B221:
$l2 = (namespace\__loadF64((($l42 + (($l56) ? 16 : 24)) & 0xFFFFFFFF)));
if ((($l44 === 4))) { goto B220; }
$l41 = 0;
namespace\__zero24($l30 + 10864);
$l57 = 0;
namespace\__storeI328($l30 + 14090, 0);
namespace\__storeI3216($l30 + 14088, 0);
$l58 = (((($l38 === 0)) ? 1299072 : $l40) + 153) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l36 = ($l58 + (namespace\__mul32((($l41 & 0xFFFFFFFF)), 160))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l40 = $l36;
if ((($l38 === $l41))) { goto B244; }
$l36 = ($l40 + 160) & 0xFFFFFFFF;
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
if ((((namespace\__loadI328U($l40)) !== $l44))) { continue 1; }
break;
}
$l40 = ($l40 + 4294967143) & 0xFFFFFFFF;
$l46 = (namespace\__loadI64($l40 + 128));
if ((!(($l46 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B203; }
$l36 = ($l46 & 0xFFFFFFFF);
$t50 = namespace\__loadI328U($l40 + 152);
namespace\__storeI328((((($l30 + 14088) & 0xFFFFFFFF) + $l36) & 0xFFFFFFFF), $t50);
$t51 = namespace\__loadF64($l40 + 136);
namespace\__storeF64((((($l30 + 10864) & 0xFFFFFFFF) + (($l36 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $t51);
$l57 = ((int)(($l46 === 1))) | $l57;
continue 1;
B244:
break;
}
if (((($l57 & 1) === 0))) { goto B274; }
$l5 = (namespace\__loadF64($l30 + 10872));
if ((((namespace\__loadI328U($l30 + 14089)) === 1))) { goto B280; }
$l3 = $l5;
goto B279;
B280:
$l49 = (namespace\__loadF64($l30 + 10864));
$l40 = (namespace\__loadI328U($l30 + 14088));
$l4 = ($l40) ? (0.0) : $l49;
$l59 = (namespace\__loadF64($l30 + 10880));
$l36 = (namespace\__loadI328U($l30 + 14090));
$l3 = ($l36) ? (0.0) : $l59;
if ((($l4 > $l3))) { goto B287; }
if ((($l3 != $l3))) { goto B287; }
if ((($l4 == $l3))) { goto B302; }
$l4 = $l3;
goto B287;
B302:
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l4))[1]))))[1];
B287:
$l49 = ($l40) ? $l49 : (0.0);
$l3 = ($l36) ? $l59 : (0.0);
if ((($l49 > $l3))) { goto B310; }
if ((($l3 != $l3))) { goto B310; }
if ((($l49 == $l3))) { goto B317; }
$l49 = $l3;
goto B310;
B317:
$l49 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l49))[1]))))[1];
B310:
$l3 = $l2;
$l49 = $l5 + ($l49 + $l49);
if (((((int)(($l49 > (0.0)))) === 0))) { goto B326; }
$l3 = namespace\__fdiv(($l2 * $l5), $l49);
B326:
$l5 = $l2 - ($l4 + $l4);
if ((($l3 < $l5))) { goto B332; }
if ((($l5 != $l5))) { goto B332; }
if ((($l3 == $l5))) { goto B338; }
$l3 = $l5;
goto B332;
B338:
$l3 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) | (\unpack('q', \pack('e', $l3))[1]))))[1];
B332:
if (((((int)(($l3 >= (0.0)))) === 0))) { goto B346; }
if ((($l3 != (0.0)))) { goto B279; }
B346:
$l3 = 0.0;
B279:
if ((((namespace\__loadI64($l42 + 128)) !== 1))) { goto B354; }
$l2 = $l3;
goto B220;
B354:
$l3 = $l2 - $l3;
$l2 = 0.0;
$l3 = $l3 * (0.5);
if (((((int)(($l3 >= (0.0)))) === 0))) { goto B220; }
$l2 = $l3;
if ((($l3 == (0.0)))) { goto B273; }
goto B220;
B274:
$t76 = namespace\__loadI64($l42 + 128);
$l41 = (\is_int($v64 = 2 - $t76) ? $v64 : namespace\__sub64(2, $t76));
if ((!(($l41 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B202; }
$l40 = ($l41 & 0xFFFFFFFF);
if (((namespace\__loadI328U((((($l30 + 14088) & 0xFFFFFFFF) + $l40) & 0xFFFFFFFF))))) { goto B272; }
$t80 = namespace\__loadF64((((($l30 + 10864) & 0xFFFFFFFF) + (($l40 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l3 = $l2 - $t80;
$l2 = 0.0;
if (((((int)(($l3 >= (0.0)))) === 0))) { goto B220; }
$l2 = $l3;
if ((($l3 != (0.0)))) { goto B220; }
B273:
$l2 = 0.0;
goto B220;
B272:
$t83 = namespace\__loadF64($l30 + 10864);
$t84 = namespace\__loadF64($l30 + 10880);
$l3 = $t83 + $t84;
if (((((int)(($l3 > (0.0)))) === 0))) { goto B391; }
$t86 = namespace\__loadF64($l42 + 136);
$l2 = namespace\__fdiv(($l2 * $t86), $l3);
goto B220;
B391:
$l2 = $l2 * (0.5);
B220:
$l36 = ($l55 + (namespace\__mul32((($l39 & 0xFFFFFFFF)), 608))) & 0xFFFFFFFF;
$l49 = (namespace\__loadF64($l42 + 16));
$l5 = (namespace\__loadF64($l42 + 88));
$l60 = (namespace\__loadF64($l42 + 72));
$t90 = namespace\__loadF64($l42 + 56);
$t91 = namespace\__loadF64($l42 + 40);
$l40 = (namespace\__loadI328U($l36 + 598));
$l3 = (F1582::run(($l36 + 320) & 0xFFFFFFFF, ($l36 + 368) & 0xFFFFFFFF, ($l36 + 392) & 0xFFFFFFFF, $l49, ((($l56) ? $l2 : $l49) - $l5) - $l60, $t90 + $t91, $l40));
$l59 = (namespace\__loadF64($l42 + 24));
$l56 = $l44 & 254;
$l4 = (namespace\__loadF64($l42 + 64));
$l32 = (namespace\__loadF64($l42 + 80));
$t97 = namespace\__loadF64($l42 + 32);
$t98 = namespace\__loadF64($l42 + 48);
$l2 = (F1582::run(($l36 + 344) & 0xFFFFFFFF, ($l36 + 416) & 0xFFFFFFFF, ($l36 + 440) & 0xFFFFFFFF, $l59, (((($l56 === 2)) ? $l2 : $l59) - $l4) - $l32, $t97 + $t98, $l40));
$l40 = (namespace\__loadI328U($l36 + 594));
if ((($l44 !== 2))) { goto B430; }
$l55 = (int)((($l40 & 11) === 0));
$l44 = 1;
goto B429;
B430:
if (($l44)) { goto B437; }
$l55 = 1;
goto B201;
B437:
$l55 = (int)((($l40 & 11) === 0));
if ((($l44 <= 1))) { goto B201; }
$l40 = $l40 & 255;
$l44 = ((int)(($l40 === 0))) | ((int)(($l40 === 5)));
B429:
$l49 = $l49 - $l3;
$l40 = (namespace\__loadI328U((($l36 + 40) & 0xFFFFFFFF)));
if (((namespace\__loadI328U((($l36 + 88) & 0xFFFFFFFF))))) { goto B454; }
if (($l40 & 255)) { goto B453; }
$l5 = $l49 * (0.5);
goto B452;
B454:
if ((($l44 ^ 1) | ((int)((($l40 & 255) === 0))))) { goto B452; }
B453:
$l5 = $l49 - $l60;
B452:
if ((($l56 !== 2))) { goto B200; }
$t110 = namespace\__loadI64($l42 + 128);
$l4 = $l4 + ((((($l59 - $l2) - $l4) - $l32) * (namespace\__u64tof($t110))) * (0.5));
goto B199;
B205:
$t111 = namespace\__loadI32($l30 + 10528);
$t112 = namespace\__loadI64($l30 + 10544);
F1583::run($t111, $l38, $t112);
if ((((namespace\__loadI328U($l30 + 10464)) !== 1))) { goto B477; }
F1577::run(($l30 + 10464) & 0xFFFFFFFF);
B477:
$__bloodpdfEngineG0 = ($l30 + 14992) & 0xFFFFFFFF;
return;
B204:
namespace\f48(1378629295, 410);
namespace\__trap();
B203:
namespace\f48(1130382839, 41);
namespace\__trap();
B202:
namespace\f45(1130382839, 158);
namespace\__trap();
B201:
$t115 = namespace\__loadI64($l42 + 128);
$l5 = $l5 + ((((($l49 - $l3) - $l5) - $l60) * (namespace\__u64tof($t115))) * (0.5));
B200:
$l49 = $l59 - $l2;
$l40 = (namespace\__loadI328U((($l36 + 64) & 0xFFFFFFFF)));
if (((namespace\__loadI328U((($l36 + 16) & 0xFFFFFFFF))))) { goto B502; }
if (($l40 & 255)) { goto B501; }
$l4 = $l49 * (0.5);
goto B199;
B502:
if ((($l55 ^ 1) | ((int)((($l40 & 255) === 0))))) { goto B199; }
B501:
$l4 = $l49 - $l32;
B199:
namespace\__storeF64($l30 + 10408, $l2);
$t121 = namespace\__loadF64($l42 + 8);
$l32 = $l4 + $t121;
namespace\__storeF64($l30 + 10392, $l32);
$t122 = namespace\__loadF64($l42);
$l60 = $l5 + $t122;
namespace\__storeF64($l30 + 10384, $l60);
namespace\__storeF64($l30 + 10400, $l3);
if (((((int)(($l3 > (0.0)))) === 0))) { goto B524; }
if (((((int)(($l2 > (0.0)))) === 0))) { goto B524; }
F1547::run(($l30 + 14056) & 0xFFFFFFFF, ($l30 + 10384) & 0xFFFFFFFF);
$l4 = (namespace\__loadF64($l30 + 14072));
$l49 = (namespace\__loadF64($l30 + 14080));
F1548::run(($l30 + 13992) & 0xFFFFFFFF, ($l36 + 96) & 0xFFFFFFFF, $l4, $l49);
if ((((namespace\__loadI328U((($l36 + 593) & 0xFFFFFFFF))) === 0))) { goto B535; }
$t129 = namespace\__loadI32($l36 + 590);
F1551::run($l0, ($l30 + 14056) & 0xFFFFFFFF, ($l30 + 13992) & 0xFFFFFFFF, $t129);
B535:
$l56 = ((int)(($l4 > (0.0)))) & ((int)(($l49 > (0.0))));
$l59 = ($l4 + $l4) * $l49;
$l47 = (namespace\__loadI64($l36 + 304));
$l39 = (\is_int($v64 = $l47 + -1) ? $v64 : namespace\__add64($l47, -1));
$l41 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l47 === $l41))) { goto B554; }
$l46 = (\is_int($v64 = $l39 - $l41) ? $v64 : namespace\__sub64($l39, $l41));
if (((($l39 ^ \PHP_INT_MIN) < ($l46 ^ \PHP_INT_MIN)))) { goto B553; }
$l40 = ((namespace\__loadI32($l36 + 296)) + (namespace\__mul32((($l46 & 0xFFFFFFFF)), 472))) & 0xFFFFFFFF;
$l46 = (namespace\__loadI64($l40 + 464));
if (((($l46 & 255) !== 1))) { goto B560; }
F837::run(($l30 + 10864) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, $l45, ($l40 + 304) & 0xFFFFFFFF, 56);
namespace\__copy($__bloodpdfEngineM, $l24, ($l40 + 360) & 0xFFFFFFFF, 48);
$l44 = (namespace\__loadI3216U($l40 + 432));
namespace\__storeI328($l22, (namespace\__loadI328U((($l40 + 434) & 0xFFFFFFFF))));
namespace\__storeI3216($l30 + 13896, $l44);
F1113::run(($l30 + 14784) & 0xFFFFFFFF, (((($l46 >> 32) & 4294967295)) & 0xFFFFFFFF), $l45, $l3, $l2, $l16, $l17);
if ((((namespace\__loadI328U($l30 + 14784)) === 0))) { goto B576; }
F546::run(($l30 + 14088) & 0xFFFFFFFF);
$t140 = namespace\f74($l52, 48, 3105222937);
namespace\__copy($__bloodpdfEngineM, $t140, $l53, 48);
namespace\__storeI32((namespace\f74($l35, 4, 3105222937)), 0);
F1541::run($l0, ($l30 + 14088) & 0xFFFFFFFF, ($l30 + 10384) & 0xFFFFFFFF, ($l30 + 10384) & 0xFFFFFFFF, ($l30 + 13992) & 0xFFFFFFFF, ($l30 + 10864) & 0xFFFFFFFF);
F1584::run(($l30 + 14088) & 0xFFFFFFFF);
B576:
namespace\f860(($l30 + 10864) & 0xFFFFFFFF);
goto B550;
B560:
$l46 = (namespace\__loadI64((($l40 + 456) & 0xFFFFFFFF)));
$t143 = namespace\__loadI64((($l40 + 448) & 0xFFFFFFFF));
if (((((($l46 < -6917529027641081856)) ? (((($l46 >> 56) & 255)) & 31) : $t143) === 0))) { goto B550; }
namespace\__storeI64($l48, 0);
namespace\__storeI64($l48 + 8, 0);
namespace\__storeI64($l43, 0);
namespace\__storeI64($l43 + 8, 0);
namespace\__storeI328($l43 + 16, 0);
namespace\__storeI64($l30 + 14128, 4618441417868443648);
namespace\__storeI64($l30 + 14120, 4622945017495814144);
namespace\__storeI64($l30 + 14112, 4650616558573448069);
namespace\__storeI64($l30 + 14104, 4648447354073241354);
namespace\__storeI64($l30 + 14096, 4622945017495814144);
namespace\__storeI64($l30 + 14088, 4622945017495814144);
namespace\__storeI64($l30 + 14160, 4624971637328130867);
namespace\__storeI64($l30 + 14152, 4624971637328130867);
$l40 = ($l40 + 440) & 0xFFFFFFFF;
$t145 = namespace\__loadI32($l36 + 586);
F1064::run(($l30 + 14912) & 0xFFFFFFFF, $l40, $t145, ($l30 + 14088) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l30 + 14912)) === 0))) { goto B612; }
namespace\__copy($__bloodpdfEngineM, ($l30 + 14840) & 0xFFFFFFFF, $l54, 72);
if ((((int)(((namespace\__loadI328U($l30 + 14906)) !== 0))) & $l56)) { goto B552; }
$l5 = namespace\__fdiv(((namespace\__loadF64($l30 + 14864)) * (3.141592653589793)), (180.0));
$t151 = F220::run($l5);
$t152 = F219::run($l5);
$l5 = ($l4 * (\abs($t151))) + ($l49 * (\abs($t152)));
goto B551;
B612:
namespace\__storeI64($l48, 0);
namespace\__storeI64($l48 + 8, 0);
namespace\__storeI64($l43, 0);
namespace\__storeI64($l43 + 8, 0);
namespace\__storeI328($l43 + 16, 0);
namespace\__storeI64($l30 + 14128, 4618441417868443648);
namespace\__storeI64($l30 + 14120, 4622945017495814144);
namespace\__storeI64($l30 + 14112, 4650616558573448069);
namespace\__storeI64($l30 + 14104, 4648447354073241354);
namespace\__storeI64($l30 + 14096, 4622945017495814144);
namespace\__storeI64($l30 + 14088, 4622945017495814144);
namespace\__storeI64($l30 + 14160, 4624971637328130867);
namespace\__storeI64($l30 + 14152, 4624971637328130867);
F1063::run(($l30 + 10552) & 0xFFFFFFFF, $l40, 4278190080, ($l30 + 14088) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l30 + 10552)) === 0))) { goto B550; }
F1554::run($l0, ($l30 + 14056) & 0xFFFFFFFF, ($l30 + 13992) & 0xFFFFFFFF, $l51);
goto B550;
B554:
namespace\__storeI328($l30 + 14088, 0);
F1585::run($l0, ($l30 + 14056) & 0xFFFFFFFF, ($l30 + 13992) & 0xFFFFFFFF, ($l36 + 488) & 0xFFFFFFFF, ($l36 + 536) & 0xFFFFFFFF, ($l36 + 504) & 0xFFFFFFFF, ($l36 + 520) & 0xFFFFFFFF, 0, ($l30 + 14088) & 0xFFFFFFFF);
goto B524;
B553:
namespace\f45(783496810, 30);
namespace\__trap();
B552:
$t155 = F907::run($l4, $l49);
$l5 = namespace\__fdiv($l59, $t155);
B551:
F910::run(($l30 + 14840) & 0xFFFFFFFF, $l5);
namespace\__copy($__bloodpdfEngineM, $l20, ($l30 + 14840) & 0xFFFFFFFF, 72);
namespace\__copy($__bloodpdfEngineM, ($l30 + 10792) & 0xFFFFFFFF, $l20, 72);
F1553::run($l0, ($l30 + 14056) & 0xFFFFFFFF, ($l30 + 13992) & 0xFFFFFFFF, ($l30 + 10792) & 0xFFFFFFFF);
B550:
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
continue 1;
}
B524:
$l25 = (\is_int($v64 = $l25 + 1) ? $v64 : namespace\__add64($l25, 1));
$l40 = (namespace\__loadI32($l42 + 148));
if ((($l40 === 4294967295))) { goto B667; }
if ((!(($l40 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B667; }
$l5 = 0.0;
$t159 = namespace\__loadF64($l42 + 56);
$t160 = namespace\__loadF64($l42 + 40);
$l3 = ($l3 - $t159) - $t160;
if (((((int)(($l3 >= (0.0)))) === 0))) { goto B675; }
$l5 = $l3;
if ((($l3 != (0.0)))) { goto B675; }
$l5 = 0.0;
B675:
$t163 = namespace\__loadF64($l42 + 32);
$t164 = namespace\__loadF64($l42 + 48);
$l2 = ($l2 - $t163) - $t164;
if (((((int)(($l2 >= (0.0)))) === 0))) { goto B687; }
if ((($l2 != (0.0)))) { goto B686; }
B687:
$l2 = 0.0;
B686:
$l41 = (namespace\__loadI64($l29 + 8));
$l39 = (namespace\__loadI64($l28 + 216));
F110::run(($l30 + 10280) & 0xFFFFFFFF, ($l18 + ((($l40 * 136) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l28, $l29);
$t169 = namespace\__loadF64($l42 + 56);
$l3 = $l60 + $t169;
$l4 = (namespace\__loadF64($l30 + 10296));
$t171 = namespace\__loadI328U($l36 + 596);
$l40 = (1 << ($t171 & 31)) & 0xFFFFFFFF;
if (($l40 & 25)) { goto B707; }
if (($l40 & 36)) { goto B712; }
$l3 = (($l5 > $l4)) ? ($l3 + (($l5 - $l4) * (0.5))) : $l3;
goto B707;
B712:
$l3 = (($l5 > $l4)) ? ($l3 + ($l5 - $l4)) : $l3;
B707:
$t174 = namespace\__loadF64($l30 + 10304);
$l4 = $l2 - $t174;
$t175 = namespace\__loadF64($l42 + 32);
$l5 = $l32 + $t175;
$l2 = 0.0;
$t177 = ((namespace\__loadI328U($l36 + 597)) + 4294967295) & 0xFFFFFFFF;
if ($t177 === 0) { goto B725; } elseif ($t177 === 1) { goto B726; } elseif ($t177 === 2) { goto B726; } elseif ($t177 === 3) { goto B727; } else { goto B726; }
B727:
$l2 = $l4;
goto B725;
B726:
$l2 = $l4 * (0.5);
B725:
$t178 = namespace\__loadF64($l30 + 10280);
$t179 = namespace\__loadF64($l30 + 10288);
F615::run(($l30 + 10280) & 0xFFFFFFFF, $l3 - $t178, ($l5 + $l2) - $t179, $l28, $l29);
namespace\__storeI64($l30 + 152, 0);
namespace\__storeI64($l30 + 144, 0);
namespace\__storeI64($l30 + 168, -4616189618054758400);
namespace\__storeI64($l30 + 160, -4616189618054758400);
F751::run($l0, ($l30 + 10280) & 0xFFFFFFFF, $l26, $l27, $l28, $l29, $l15, $l16, $l17, ($l30 + 144) & 0xFFFFFFFF);
F756::run($l28, $l39);
F523::run($l29, $l41);
continue 1;
B667:
$l40 = ($l42 + 96) & 0xFFFFFFFF;
$l41 = (namespace\__loadI64((($l42 + 112) & 0xFFFFFFFF)));
$t181 = namespace\__loadI64((($l42 + 104) & 0xFFFFFFFF));
if (((((($l41 < -6917529027641081856)) ? (((($l41 >> 56) & 255)) & 31) : $t181) === 0))) { continue 1; }
if ((((namespace\__loadF64($l36 + 552)) <= (0.0)))) { continue 1; }
$l44 = (namespace\__loadI32($l42 + 144));
F1586::run(($l30 + 10864) & 0xFFFFFFFF, $l36);
namespace\__copy($__bloodpdfEngineM, ($l30 + 7152) & 0xFFFFFFFF, ($l30 + 10864) & 0xFFFFFFFF, 3128);
$l5 = 0.0;
$t186 = namespace\__loadF64($l42 + 56);
$t187 = namespace\__loadF64($l42 + 40);
$l3 = ($l3 - $t186) - $t187;
if (((((int)(($l3 >= (0.0)))) === 0))) { goto B763; }
$l5 = $l3;
if ((($l3 != (0.0)))) { goto B763; }
$l5 = 0.0;
B763:
$t190 = namespace\__loadF64($l42 + 32);
$t191 = namespace\__loadF64($l42 + 48);
$l3 = ($l2 - $t190) - $t191;
if (((((int)(($l3 >= (0.0)))) === 0))) { goto B775; }
if ((($l3 != (0.0)))) { goto B774; }
B775:
$l3 = 0.0;
B774:
$t194 = namespace\__loadF64($l36 + 552);
F1587::run(($l30 + 7128) & 0xFFFFFFFF, $l15, $l44, $l40, $t194, $l5, ($l30 + 7152) & 0xFFFFFFFF);
$l4 = (F1173::run($l15, $l44, ($l30 + 7152) & 0xFFFFFFFF));
namespace\f860(($l30 + 7152) & 0xFFFFFFFF);
$t196 = namespace\__loadF64($l36 + 552);
$l2 = (F117::run($l15, $l44, $t196));
$t198 = namespace\__loadF64($l36 + 552);
$t199 = F118::run($l15, $l44, $t198);
$l49 = -$t199;
$l56 = 0;
if ((($l44 < 14))) { goto B798; }
$t201 = namespace\__loadI64($l15 + 32);
$l56 = (int)(namespace\__ltu64(((($l44 + 4294967282) & 0xFFFFFFFF)), $t201));
B798:
F141::run(($l30 + 24) & 0xFFFFFFFF, $l56, $l4, $l2, $l49);
$l39 = (namespace\__loadI64($l30 + 7136));
$l59 = $l3 - ($l4 * (namespace\__u64tof($l39)));
$l3 = 0.0;
$l49 = (namespace\__loadF64($l30 + 24));
$t205 = ((namespace\__loadI328U($l36 + 597)) + 4294967295) & 0xFFFFFFFF;
if ($t205 === 0) { goto B811; } elseif ($t205 === 1) { goto B812; } elseif ($t205 === 2) { goto B812; } elseif ($t205 === 3) { goto B813; } else { goto B812; }
B813:
$l3 = $l59;
goto B811;
B812:
$l3 = $l59 * (0.5);
B811:
$t206 = namespace\__loadF64($l42 + 32);
$l3 = $l49 + ($l2 + ($l3 + ($l32 + $t206)));
$l2 = $l3;
if ((($l56 === 0))) { goto B826; }
$l2 = (namespace\f1588($l3));
B826:
if ((($l39 === 1))) { goto B833; }
$l55 = (namespace\__loadI32($l30 + 7128));
goto B832;
B833:
$l55 = (namespace\__loadI32($l30 + 7128));
$t212 = namespace\__loadI64($l36 + 232);
if ((($l56 ^ 1) | ((int)((($t212 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))))) { goto B832; }
if ((((namespace\__loadF64($l55 + 32)) != (0.0)))) { goto B832; }
$t216 = namespace\__loadI64($l30 + 7144);
F1589::run($l55, 1, $t216);
$l39 = 0;
namespace\__zero24($l30 + 7104);
namespace\__storeI64($l30 + 7080, 0);
namespace\__storeI64($l30 + 7088, 0);
namespace\__storeI64($l30 + 7096, 0);
$l47 = (namespace\__loadI64($l36 + 232));
$l4 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l40 = namespace\__mul32((($l39 & 0xFFFFFFFF)), 112);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l47 === $l39))) { goto B863; }
$t219 = namespace\__loadI32($l36 + 224);
$t220 = namespace\__loadI64($l36 + 232);
F1581::run($l30, (($t220 === 0)) ? 1299072 : (($t219 + $l40) & 0xFFFFFFFF), 1, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14);
$l41 = (namespace\__loadI64($l30 + 16));
namespace\__storeI64($l30 + 7072, $l41);
$l46 = (namespace\__loadI64($l30 + 8));
namespace\__storeI64($l30 + 7064, $l46);
namespace\__storeI64($l30 + 7056, (namespace\__loadI64($l30)));
if (((((($l41 < -6917529027641081856)) ? (((($l41 >> 56) & 255)) & 31) : $l46) !== 0))) { goto B879; }
if ((($l41 < 1))) { goto B882; }
namespace\f64(($l30 + 7056) & 0xFFFFFFFF);
B882:
$l39 = (\is_int($v64 = $l39 + 1) ? $v64 : namespace\__add64($l39, 1));
$l40 = ($l40 + 112) & 0xFFFFFFFF;
continue 1;
B879:
break;
}
$l39 = (\is_int($v64 = $l39 + 1) ? $v64 : namespace\__add64($l39, 1));
$t226 = namespace\__loadF64($l36 + 552);
$t227 = namespace\__loadF64($l36 + 568);
$t228 = namespace\__loadI328U($l36 + 599);
$t229 = namespace\__loadI328U($l36 + 600);
$l3 = (F1183::run($l15, $l44, ($l30 + 7056) & 0xFFFFFFFF, $t226, $t227, $t228, $t229));
$l40 = (namespace\f74(($l30 + 7104) & 0xFFFFFFFF, 24, 2757258591));
namespace\__storeI64($l40 + 16, (namespace\__loadI64($l30 + 7072)));
namespace\__storeI64($l40 + 8, (namespace\__loadI64($l30 + 7064)));
namespace\__storeI64($l40, (namespace\__loadI64($l30 + 7056)));
$t235 = namespace\f74(($l30 + 7080) & 0xFFFFFFFF, 8, 2757258591);
$l3 = (($l3 <= (0.0))) ? $l3 : ((\ceil((($l3 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
namespace\__storeF64($t235, $l3);
$l4 = $l4 + $l3;
continue 1;
B863:
break;
}
$t236 = namespace\__loadF64($l42 + 56);
$l3 = $l60 + $t236;
$t237 = namespace\__loadI328U($l36 + 596);
$l40 = (1 << ($t237 & 31)) & 0xFFFFFFFF;
if (($l40 & 25)) { goto B918; }
if (($l40 & 36)) { goto B923; }
$l3 = (($l5 > $l4)) ? ($l3 + (($l5 - $l4) * (0.5))) : $l3;
goto B918;
B923:
$l3 = (($l5 > $l4)) ? ($l3 + ($l5 - $l4)) : $l3;
B918:
$l56 = ($l36 + 586) & 0xFFFFFFFF;
$l41 = 0;
$l46 = (namespace\__loadI64($l30 + 7088));
$l39 = (namespace\__loadI64($l30 + 7112));
$l55 = (namespace\__loadI32($l30 + 7104));
$l40 = $l55;
$l57 = (namespace\__loadI32($l30 + 7080));
$l42 = $l57;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l39 === $l41))) { goto B946; }
$t245 = namespace\__loadF64($l36 + 552);
$t246 = namespace\__loadF64($l36 + 568);
$t247 = namespace\__loadI328U($l36 + 599);
$t248 = namespace\__loadI328U($l36 + 600);
F1313::run(($l30 + 6744) & 0xFFFFFFFF, $l15, $l44, $l40, $t245, $l56, $l3, $l2, $t246, 0.0, $t247, $t248);
F1590::run($l15, ($l30 + 6744) & 0xFFFFFFFF);
F1408::run($l0, ($l30 + 6744) & 0xFFFFFFFF);
if ((($l46 !== $l41))) { goto B945; }
namespace\f48(1378629295, 806);
namespace\__trap();
B946:
if ((((namespace\__loadI64($l30 + 7096)) === 0))) { goto B961; }
namespace\f85($l57);
B961:
$t252 = namespace\__loadI64($l30 + 7120);
namespace\f346($l55, $l39, $t252);
continue 2;
B945:
$l40 = ($l40 + 24) & 0xFFFFFFFF;
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$t253 = namespace\__loadF64($l42);
$l3 = $l3 + $t253;
$l42 = ($l42 + 8) & 0xFFFFFFFF;
continue 1;
}
B832:
$l58 = ($l36 + 586) & 0xFFFFFFFF;
$l46 = (namespace\__loadI64($l30 + 7144));
$l41 = $l39;
$l40 = $l55;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B984; }
$t256 = namespace\__loadF64($l42 + 56);
$l2 = $l60 + $t256;
$l49 = (namespace\__loadF64((($l40 + 24) & 0xFFFFFFFF)));
$t258 = namespace\__loadI328U($l36 + 596);
$l57 = (1 << ($t258 & 31)) & 0xFFFFFFFF;
if (($l57 & 25)) { goto B993; }
if (($l57 & 36)) { goto B998; }
$l2 = (($l5 > $l49)) ? ($l2 + (($l5 - $l49) * (0.5))) : $l2;
goto B993;
B998:
$l2 = (($l5 > $l49)) ? ($l2 + ($l5 - $l49)) : $l2;
B993:
$l59 = (namespace\__loadF64($l36 + 552));
$l49 = $l3;
if ((($l56 === 0))) { goto B1009; }
$l49 = (namespace\f1588($l3));
B1009:
$t264 = namespace\__loadF64($l36 + 568);
$t265 = namespace\__loadF64((($l40 + 32) & 0xFFFFFFFF));
$t266 = namespace\__loadI328U($l36 + 599);
$t267 = namespace\__loadI328U($l36 + 600);
F1313::run(($l30 + 6432) & 0xFFFFFFFF, $l15, $l44, $l40, $l59, $l58, $l2, $l49, $t264, $t265, $t266, $t267);
F1590::run($l15, ($l30 + 6432) & 0xFFFFFFFF);
F1408::run($l0, ($l30 + 6432) & 0xFFFFFFFF);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l40 = ($l40 + 48) & 0xFFFFFFFF;
$l3 = $l4 + $l3;
continue 1;
}
B984:
F1589::run($l55, $l39, $l46);
continue 1;
}
B64:
$l50 = $l2;
B63:
$l61 = (namespace\__loadF64($l1 + 496));
$l62 = (namespace\__loadF64($l1 + 488));
$l46 = 0;
$l40 = 0;
$l59 = 0.0;
$l63 = (namespace\__loadF64($l1 + 480));
$l2 = $l63;
$l60 = 0.0;
$l45 = 4;
$t271 = $l44;
if ($t271 === 0) { goto B1046; } elseif ($t271 === 1) { goto B1060; } elseif ($t271 === 2) { goto B1058; } elseif ($t271 === 3) { goto B1056; } elseif ($t271 === 4) { goto B1063; } elseif ($t271 === 5) { goto B1062; } elseif ($t271 === 6) { goto B1059; } elseif ($t271 === 7) { goto B1057; } elseif ($t271 === 8) { goto B1055; } elseif ($t271 === 9) { goto B1061; } elseif ($t271 === 10) { goto B1052; } elseif ($t271 === 11) { goto B1052; } elseif ($t271 === 12) { goto B1052; } elseif ($t271 === 13) { goto B1053; } elseif ($t271 === 14) { goto B1053; } elseif ($t271 === 15) { goto B1053; } else { goto B1046; }
B1063:
$l2 = $l63;
goto B1048;
B1062:
$l59 = (namespace\__loadF64($l1 + 472)) - $l61;
$l2 = $l61;
$l60 = 0.0;
goto B1047;
B1061:
$l59 = (namespace\__loadF64($l1 + 472)) - $l61;
$l2 = $l61;
goto B1048;
B1060:
$l3 = 1.0;
$l45 = 0;
$l40 = 1;
$l50 = $l50 - $l49;
if ((($l50 < (1.0)))) { goto B1050; }
if ((($l50 != $l50))) { goto B1050; }
if ((($l50 == (1.0)))) { goto B1050; }
$l2 = $l63;
$l60 = $l49;
$l3 = $l50;
goto B1046;
B1059:
$l59 = (namespace\__loadF64($l1 + 472)) - $l61;
$l40 = 1;
$l3 = $l50 - $l49;
if ((($l3 < (1.0)))) { goto B1051; }
if ((($l3 != $l3))) { goto B1051; }
if ((($l3 == (1.0)))) { goto B1054; }
goto B1049;
B1058:
$l3 = 1.0;
$l46 = 1;
$l45 = 0;
$l40 = 1;
$l50 = $l50 - $l49;
if ((($l50 < (1.0)))) { goto B1050; }
if ((($l50 != $l50))) { goto B1050; }
if ((($l50 == (1.0)))) { goto B1050; }
$l2 = $l63;
$l60 = $l49;
$l3 = $l50;
goto B1046;
B1057:
$l59 = (namespace\__loadF64($l1 + 472)) - $l61;
$l46 = 1;
$l40 = 1;
$l3 = $l50 - $l49;
if ((($l3 < (1.0)))) { goto B1051; }
if ((($l3 != $l3))) { goto B1051; }
if ((($l3 != (1.0)))) { goto B1049; }
goto B1054;
B1056:
$l3 = 1.0;
$l46 = 2;
$l45 = 0;
$l40 = 1;
$l50 = $l50 - $l49;
if ((($l50 < (1.0)))) { goto B1050; }
if ((($l50 != $l50))) { goto B1050; }
if ((($l50 == (1.0)))) { goto B1050; }
$l2 = $l63;
$l60 = $l49;
$l3 = $l50;
goto B1046;
B1055:
$l59 = (namespace\__loadF64($l1 + 472)) - $l61;
$l46 = 2;
$l40 = 1;
$l3 = $l50 - $l49;
if ((($l3 < (1.0)))) { goto B1051; }
if ((($l3 != $l3))) { goto B1051; }
if ((($l3 != (1.0)))) { goto B1049; }
B1054:
$l40 = 1;
goto B1051;
B1053:
$l3 = $l62;
$l59 = $l50;
B1052:
$l60 = $l59;
$l45 = 0;
$l40 = 1;
$l2 = $l31;
$l59 = $l63;
$t295 = ($l44 + 4294967295) & 0xFFFFFFFF;
if ($t295 === 0) { goto B1046; } elseif ($t295 === 1) { goto B1189; } elseif ($t295 === 2) { goto B1188; } elseif ($t295 === 3) { goto B1179; } elseif ($t295 === 4) { goto B1179; } elseif ($t295 === 5) { goto B1185; } elseif ($t295 === 6) { goto B1187; } elseif ($t295 === 7) { goto B1186; } elseif ($t295 === 8) { goto B1179; } elseif ($t295 === 9) { goto B1178; } elseif ($t295 === 10) { goto B1184; } elseif ($t295 === 11) { goto B1183; } elseif ($t295 === 12) { goto B1180; } elseif ($t295 === 13) { goto B1182; } elseif ($t295 === 14) { goto B1181; } else { goto B1179; }
B1189:
$l46 = 1;
goto B1176;
B1188:
$l46 = 2;
goto B1176;
B1187:
$l46 = 1;
goto B1185;
B1186:
$l46 = 2;
B1185:
$l40 = 1;
$l2 = $l31;
$l59 = $l63;
$l45 = 1;
goto B1046;
B1184:
$l46 = 1;
goto B1178;
B1183:
$l46 = 2;
goto B1178;
B1182:
$l46 = 1;
goto B1180;
B1181:
$l46 = 2;
B1180:
$l45 = 3;
goto B1177;
B1179:
$l40 = 0;
$l2 = $l31;
$l59 = $l63;
goto B1047;
B1178:
$l45 = 2;
B1177:
$l40 = 0;
B1176:
$l2 = $l31;
$l59 = $l63;
goto B1046;
B1051:
$l2 = $l61;
$l60 = $l49;
$l3 = 1.0;
$l45 = 1;
goto B1046;
B1050:
$l2 = $l63;
$l60 = $l49;
goto B1046;
B1049:
$l40 = 1;
$l2 = $l61;
$l60 = $l49;
$l45 = 1;
goto B1046;
B1048:
$l60 = $l50;
$l3 = $l62;
B1047:
$l45 = 4;
B1046:
$l50 = (namespace\f253($l42, $l2));
$l63 = (namespace\f253(($l42 + 24) & 0xFFFFFFFF, $l3));
$l61 = (namespace\f253(($l42 + 48) & 0xFFFFFFFF, $l2));
$l62 = (namespace\f253(($l42 + 72) & 0xFFFFFFFF, $l3));
$t300 = namespace\__loadF64($l42 + 160);
$t301 = namespace\__loadF64($l42 + 192);
$l49 = $t300 + (($l2 * $t301) * (0.01));
$t302 = namespace\__loadF64($l42 + 488);
$t303 = namespace\__loadI328U((($l42 + 500) & 0xFFFFFFFF));
$l64 = (F679::run($t302, $t303));
$t305 = namespace\__loadF64($l42 + 168);
$t306 = namespace\__loadF64($l42 + 200);
$l65 = $t305 + (($l3 * $t306) * (0.01));
$t307 = namespace\__loadF64($l42 + 536);
$t308 = namespace\__loadI328U((($l42 + 548) & 0xFFFFFFFF));
$l66 = (F679::run($t307, $t308));
$t310 = namespace\__loadF64($l42 + 176);
$t311 = namespace\__loadF64($l42 + 208);
$l67 = $t310 + (($l2 * $t311) * (0.01));
$t312 = namespace\__loadF64($l42 + 504);
$t313 = namespace\__loadI328U((($l42 + 516) & 0xFFFFFFFF));
$l68 = (F679::run($t312, $t313));
$t315 = namespace\__loadF64($l42 + 184);
$t316 = namespace\__loadF64($l42 + 216);
$l69 = $t315 + (($l3 * $t316) * (0.01));
$t317 = namespace\__loadF64($l42 + 520);
$t318 = namespace\__loadI328U((($l42 + 532) & 0xFFFFFFFF));
$l70 = (F679::run($t317, $t318));
$l39 = (namespace\__loadI64((($l42 + 472) & 0xFFFFFFFF)));
if ((($l39 !== 0))) { goto B1295; }
$l39 = (namespace\__loadI64($l42 + 288));
namespace\__storeI64($l30 + 96, $l39);
namespace\__storeI64($l30 + 88, (namespace\__loadI64($l42 + 280)));
namespace\__storeI64($l30 + 80, (namespace\__loadI64($l42 + 272)));
if ((($l39 > 0))) { goto B1308; }
if ((($l39 !== -5764607523034234880))) { goto B1307; }
B1308:
namespace\f73(($l30 + 80) & 0xFFFFFFFF);
B1307:
namespace\f75(($l30 + 40) & 0xFFFFFFFF, 0, 0, 0, 24, 2757258591);
$l39 = (namespace\__loadI64($l30 + 48));
$l48 = (namespace\__loadI32($l30 + 40));
namespace\__storeI64($l48 + 16, (namespace\__loadI64($l30 + 96)));
namespace\__storeI64($l48 + 8, (namespace\__loadI64($l30 + 88)));
namespace\__storeI64($l48, (namespace\__loadI64($l30 + 80)));
$t332 = namespace\__loadI3216U($l42 + 584);
$t333 = namespace\__loadI328U($l42 + 595);
$l44 = (F1172::run($l15, $l48, 1, $t332, $t333, 100.0));
namespace\f346($l48, 1, $l39);
goto B1294;
B1295:
$t335 = namespace\__loadI32($l42 + 464);
$t336 = namespace\__loadI3216U($l42 + 584);
$t337 = namespace\__loadI328U($l42 + 595);
$l44 = (F1172::run($l15, $t335, $l39, $t336, $t337, 100.0));
B1294:
$l64 = $l64 + $l49;
$l65 = $l66 + $l65;
$l66 = $l68 + $l67;
$l67 = $l70 + $l69;
$l52 = (namespace\__loadI328U($l42 + 598));
if ((($l40 === 0))) { goto B1354; }
$l56 = ($l42 + 320) & 0xFFFFFFFF;
$l40 = (namespace\__loadI328U((($l42 + 336) & 0xFFFFFFFF)));
$l53 = (int)(($l40 === 0));
if ((($l43 === 4294967295))) { goto B1353; }
if ((($l43 >= $l35))) { goto B1346; }
$l49 = $l65 + $l67;
$t344 = namespace\__loadF64((((($l18 + ((($l43 * 136) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF));
$t345 = F1582::run($l56, ($l42 + 368) & 0xFFFFFFFF, ($l42 + 392) & 0xFFFFFFFF, $l3, $l49 + $t344, $l49, (int)((($l52 & 255) !== 0)));
$l49 = $l63 + ($l62 + $t345);
goto B1347;
B1354:
$l40 = ($l42 + 344) & 0xFFFFFFFF;
$l53 = (int)(((namespace\__loadI328U((($l42 + 360) & 0xFFFFFFFF))) === 0));
if ((($l43 === 4294967295))) { goto B1352; }
if ((($l43 >= $l35))) { goto B1346; }
$l49 = $l64 + $l66;
$t349 = namespace\__loadF64((((($l18 + ((($l43 * 136) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$t350 = F1582::run($l40, ($l42 + 416) & 0xFFFFFFFF, ($l42 + 440) & 0xFFFFFFFF, $l2, $l49 + $t349, $l49, (int)((($l52 & 255) !== 0)));
$l49 = $l61 + ($l50 + $t350);
goto B1347;
B1353:
$l68 = 0.0;
if (($l40)) { goto B1350; }
$l39 = (namespace\__loadI64($l30 + 10456));
$t353 = namespace\__loadI64($l30 + 10448);
if (((((($l39 < -6917529027641081856)) ? (((($l39 >> 56) & 255)) & 31) : $t353) === 0))) { goto B1350; }
$l49 = (namespace\__loadF64($l42 + 552));
F1586::run(($l30 + 10864) & 0xFFFFFFFF, $l42);
namespace\__copy($__bloodpdfEngineM, ($l30 + 3304) & 0xFFFFFFFF, ($l30 + 10864) & 0xFFFFFFFF, 3128);
F1587::run(($l30 + 10416) & 0xFFFFFFFF, $l15, $l44, ($l30 + 10440) & 0xFFFFFFFF, $l49, 1000000000000.0, ($l30 + 3304) & 0xFFFFFFFF);
namespace\f860(($l30 + 3304) & 0xFFFFFFFF);
$l55 = (namespace\__loadI32($l30 + 10416));
$l54 = ($l55 + 24) & 0xFFFFFFFF;
$l68 = 0.0;
$l39 = 0;
$l47 = (namespace\__loadI64($l30 + 10424));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l40 = ($l54 + (namespace\__mul32((($l39 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l47 === $l39))) { goto B1351; }
$l39 = (\is_int($v64 = $l39 + 1) ? $v64 : namespace\__add64($l39, 1));
$l49 = (namespace\__loadF64($l40));
$l48 = ($l40 + 48) & 0xFFFFFFFF;
$l40 = $l48;
if ((($l68 > $l49))) { continue 1; }
$l40 = $l48;
if ((($l49 != $l49))) { continue 1; }
break;
}
$l68 = (($l68 == $l49)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l49))[1]) & (\unpack('q', \pack('e', $l68))[1]))))[1]) : $l49;
continue 1;
}
B1352:
$l49 = $l64 + $l66;
$l39 = (namespace\__loadI64($l30 + 10456));
$t363 = namespace\__loadI64($l30 + 10448);
if (((((int)((((($l39 < -6917529027641081856)) ? (((($l39 >> 56) & 255)) & 31) : $t363) === 0))) === 0))) { goto B1349; }
$l68 = 0.0;
goto B1348;
B1351:
$t365 = namespace\__loadI64($l30 + 10432);
F1589::run($l55, $l47, $t365);
B1350:
$l49 = $l65 + $l67;
$t366 = F1582::run($l56, ($l42 + 368) & 0xFFFFFFFF, ($l42 + 392) & 0xFFFFFFFF, $l3, $l49 + $l68, $l49, (int)((($l52 & 255) !== 0)));
$l49 = $l63 + ($l62 + $t366);
goto B1347;
B1349:
F1586::run(($l30 + 176) & 0xFFFFFFFF, $l42);
$l68 = (F1173::run($l15, $l44, ($l30 + 176) & 0xFFFFFFFF));
namespace\f860(($l30 + 176) & 0xFFFFFFFF);
B1348:
$t368 = F1582::run($l40, ($l42 + 416) & 0xFFFFFFFF, ($l42 + 440) & 0xFFFFFFFF, $l2, $l49 + $l68, $l49, (int)((($l52 & 255) !== 0)));
$l49 = $l61 + ($l50 + $t368);
B1347:
$l39 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l40 = (F797::run(($l30 + 10528) & 0xFFFFFFFF, 160, 2757258591));
namespace\__storeI328($l40 + 153, $l45);
namespace\__storeI64($l40 + 120, $l41);
namespace\__storeI64($l40 + 128, $l46);
namespace\__storeI32($l40 + 144, $l44);
namespace\__storeF64($l40 + 88, $l62);
namespace\__storeF64($l40 + 80, $l61);
namespace\__storeF64($l40 + 72, $l63);
namespace\__storeF64($l40 + 64, $l50);
namespace\__storeF64($l40 + 56, $l67);
namespace\__storeF64($l40 + 48, $l66);
namespace\__storeF64($l40 + 40, $l65);
namespace\__storeF64($l40 + 32, $l64);
namespace\__storeF64($l40 + 24, $l2);
namespace\__storeI64($l40 + 112, (namespace\__loadI64($l30 + 10456)));
namespace\__storeI64($l40 + 104, (namespace\__loadI64($l30 + 10448)));
namespace\__storeI64($l40 + 96, (namespace\__loadI64($l30 + 10440)));
namespace\__storeF64($l40 + 16, $l3);
namespace\__storeF64($l40 + 8, $l59);
namespace\__storeF64($l40, $l60);
namespace\__storeI328($l40 + 152, $l53);
namespace\__storeF64($l40 + 136, $l49);
namespace\__storeI32($l40 + 148, $l43);
$t373 = namespace\__loadI64($l30 + 10536);
$l38 = (\is_int($v64 = $t373 + 1) ? $v64 : namespace\__add64($t373, 1));
namespace\__storeI64($l30 + 10536, $l38);
continue 1;
B1346:
break;
}
namespace\f48(1378629295, 234);
namespace\__trap();
}
}
