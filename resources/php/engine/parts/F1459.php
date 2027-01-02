<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1459 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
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
$l26 = 0.0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0;
$l37 = 0.0;
$l38 = 0;
$l39 = 0.0;
$l40 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 864) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = 0;
$l10 = 0;
$l11 = (namespace\__loadI64($l2 + 8));
if ((($l11 === 0))) { goto B36; }
namespace\f73(($l8 + 8) & 0xFFFFFFFF, 0, 0, 0, 112, $l11, 0, 2594031639);
$l9 = (namespace\__loadI32($l8 + 8));
$l10 = (namespace\__loadI64($l8 + 24));
B36:
namespace\__storeI64($l2 + 8, 0);
$l12 = (namespace\__loadI32($l2));
namespace\__storeI64($l2, 0);
$l13 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l2 + 16, 0);
namespace\__store24($l8 + 840, $l10, 0, $l9);
$l14 = $l3 + (0.01);
$l15 = $l3 + (-0.01);
$l16 = ($l0 + 2776) & 0xFFFFFFFF;
$l17 = ((($l8 + 32) & 0xFFFFFFFF) + 106) & 0xFFFFFFFF;
$l18 = ((($l8 + 32) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF;
$l19 = ((($l8 + 32) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l20 = ((($l8 + 728) & 0xFFFFFFFF) + 106) & 0xFFFFFFFF;
$l21 = ((($l8 + 728) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF;
$l22 = ((($l8 + 728) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l23 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 === $l11))) { goto B72; }
namespace\__copy($__bloodpdfEngineM, ($l8 + 728) & 0xFFFFFFFF, ($l12 + (namespace\__mul32((($l23 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF, 112);
if ((($l13 !== 0))) { goto B76; }
F424::run(($l8 + 728) & 0xFFFFFFFF);
B76:
$t8 = namespace\__loadI64($l0 + 736);
$l24 = (namespace\__loadI32($l8 + 812));
if ((!(($l24 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN)))) { goto B71; }
$l25 = $l5;
$l26 = $l4;
$l27 = (namespace\__loadI32($l0 + 776));
if ((($l24 === $l27))) { goto B88; }
$l9 = ((namespace\__loadI32($l0 + 728)) + ((($l24 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l26 = (namespace\__loadF64($l9 + 2856));
$l25 = (namespace\__loadI328U($l9 + 3127));
B88:
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l9 = (namespace\__loadI32($l8 + 828));
$l28 = (namespace\__loadI64($l8 + 776));
$l29 = (namespace\__loadI64($l8 + 768));
$l30 = (namespace\__loadI32($l8 + 764));
$l31 = (namespace\__loadI32($l8 + 760));
$l32 = (namespace\__loadF64($l8 + 752));
$l33 = (namespace\__loadF64($l8 + 744));
$l34 = (namespace\__loadF64($l8 + 736));
$l35 = (namespace\__loadF64($l8 + 728));
$l36 = (namespace\__loadI3216U($l8 + 832));
if (((($l36 & 65535) === 0))) { goto B119; }
$l10 = $l36 & 65535;
namespace\__zero24($l8 + 704);
$l36 = (namespace\__loadI328U($l6));
$l37 = (namespace\__loadF64($l7));
$l38 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B133; }
F1285::run(($l8 + 32) & 0xFFFFFFFF, $l16, $l38);
namespace\__copy($__bloodpdfEngineM, ($l8 + 392) & 0xFFFFFFFF, ($l8 + 32) & 0xFFFFFFFF, 312);
$l39 = $l26;
if ((($l24 !== $l27))) { goto B141; }
$l39 = $l26;
$l40 = (namespace\__loadF64($l8 + 640));
if ((($l40 == (0.0)))) { goto B141; }
$l39 = $l40;
B141:
$l40 = (namespace\__loadF64($l8 + 608));
if ((((((int)(($l40 >= $l15))) & $l36) !== 1))) { goto B151; }
F120::run(($l8 + 392) & 0xFFFFFFFF);
goto B133;
B151:
$t35 = namespace\__loadF64($l8 + 648);
if (((((int)((($l40 + $t35) <= $l14))) === 0))) { goto B159; }
namespace\f128(($l8 + 704) & 0xFFFFFFFF, $l9);
namespace\__storeI328($l6, 1);
$l40 = (namespace\__loadF64($l8 + 648));
$l39 = (namespace\__loadF64($l8 + 608));
F120::run(($l8 + 392) & 0xFFFFFFFF);
$l40 = $l39 + $l40;
if ((($l37 > $l40))) { goto B170; }
if ((($l40 != $l40))) { goto B170; }
if ((($l37 == $l40))) { goto B176; }
$l37 = $l40;
goto B170;
B176:
$l37 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l40))[1]) & (\unpack('q', \pack('e', $l37))[1]))))[1];
B170:
namespace\__storeF64($l7, $l37);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l38 = (\is_int($v64 = $l38 + 1) ? $v64 : namespace\__add64($l38, 1));
$l36 = 1;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 1;
B159:
break;
}
$l40 = $l3 - $l40;
if (((((int)(($l40 >= (0.0)))) === 0))) { goto B194; }
if ((($l40 != (0.0)))) { goto B193; }
B194:
$l40 = 0.0;
B193:
F1458::run(($l8 + 368) & 0xFFFFFFFF, $l0, $l1, ($l8 + 392) & 0xFFFFFFFF, $l40, $l39, $l25, 0);
F120::run(($l8 + 392) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l8 + 368)) !== 1))) { goto B133; }
$l40 = (namespace\__loadF64($l8 + 384));
$t47 = namespace\__loadI32($l8 + 376);
namespace\f128(($l8 + 704) & 0xFFFFFFFF, $t47);
namespace\__storeI328($l6, 1);
if ((($l37 > $l40))) { goto B213; }
if ((($l40 != $l40))) { goto B213; }
if ((($l37 == $l40))) { goto B218; }
$l37 = $l40;
goto B213;
B218:
$l37 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l40))[1]) & (\unpack('q', \pack('e', $l37))[1]))))[1];
B213:
namespace\__storeF64($l7, $l37);
B133:
$l10 = (namespace\__loadI64($l8 + 712));
$l36 = ($l10 & 0xFFFFFFFF);
if ((((1 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B232; }
$t53 = $l36;
if ($t53 === 0) { goto B236; } elseif ($t53 === 1) { goto B235; } else { goto B236; }
B236:
if ((((namespace\__loadI64($l8 + 720)) === 0))) { goto B240; }
namespace\f80((namespace\__loadI6432U($l8 + 704)));
B240:
namespace\f150($l31, $l29, $l28);
continue 1;
B235:
$l27 = (namespace\__loadI32($l8 + 704));
$l9 = (namespace\__loadI32($l27));
$l36 = 1;
if ((((namespace\__loadI64($l8 + 720)) === 0))) { goto B231; }
namespace\f80($l27);
goto B231;
B232:
$l38 = (namespace\__loadI64($l0 + 2992));
$l27 = (namespace\__loadI32($l8 + 704));
$l9 = $l27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B266; }
$t64 = namespace\__loadI6432U($l9);
$t65 = F1223::run($l16, $t64);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l9 = ($l9 + 4) & 0xFFFFFFFF;
continue 1;
}
B266:
if ((((namespace\__loadI64($l8 + 720)) === 0))) { goto B278; }
namespace\f80($l27);
B278:
$l9 = ($l38 & 0xFFFFFFFF);
B231:
if (((((int)((($l35 + $l33) > $l37))) === 0))) { goto B286; }
$l33 = $l37 - $l35;
if (((((int)(($l33 >= (0.0)))) === 0))) { goto B289; }
if ((($l33 != (0.0)))) { goto B286; }
B289:
$l33 = 0.0;
B286:
namespace\__storeI64($l19, (namespace\__loadI64($l22)));
namespace\__storeI64($l19 + 8, (namespace\__loadI64($l22 + 8)));
namespace\__storeI64($l19 + 16, (namespace\__loadI64($l22 + 16)));
namespace\__storeI32($l19 + 24, (namespace\__loadI32($l22 + 24)));
namespace\__storeI64($l18, (namespace\__loadI64($l21)));
namespace\__storeI32($l18 + 8, (namespace\__loadI32($l21 + 8)));
namespace\__storeI64($l8 + 80, $l28);
namespace\__storeI64($l8 + 72, $l29);
namespace\__storeI32($l8 + 68, $l30);
namespace\__storeI32($l8 + 64, $l31);
namespace\__storeF64($l8 + 56, $l32);
namespace\__storeF64($l8 + 48, $l33);
namespace\__storeF64($l8 + 40, $l34);
namespace\__storeF64($l8 + 32, $l35);
namespace\__storeI32($l8 + 116, $l24);
namespace\__storeI32($l17, (namespace\__loadI32($l20)));
namespace\__storeI3216($l17 + 4, (namespace\__loadI3216U($l20 + 4)));
namespace\__storeI3216($l8 + 136, $l36);
namespace\__storeI32($l8 + 132, $l9);
namespace\f145(($l8 + 840) & 0xFFFFFFFF, ($l8 + 32) & 0xFFFFFFFF);
continue 1;
B119:
if ((($l29 === 0))) { goto B328; }
namespace\__storeI64($l8 + 360, $l28);
namespace\__storeI64($l8 + 352, $l29);
namespace\__storeI32($l8 + 348, $l30);
namespace\__storeI32($l8 + 344, $l31);
F1459::run($l0, $l1, ($l8 + 344) & 0xFFFFFFFF, $l3, $l26, $l25, $l6, $l7);
$l38 = (namespace\__loadI64($l8 + 360));
$l27 = (namespace\__loadI32($l8 + 348));
$l36 = (namespace\__loadI32($l8 + 344));
$l10 = (namespace\__loadI64($l8 + 352));
namespace\f150(0, 0, 0);
if ((($l10 === 0))) { goto B70; }
$l37 = (namespace\__loadF64($l7));
if (((((int)((($l35 + $l33) > $l37))) === 0))) { goto B347; }
$l33 = $l37 - $l35;
if (((((int)(($l33 >= (0.0)))) === 0))) { goto B352; }
if ((($l33 != (0.0)))) { goto B347; }
B352:
$l33 = 0.0;
B347:
namespace\__storeI64($l19, (namespace\__loadI64($l22)));
namespace\__storeI64($l19 + 8, (namespace\__loadI64($l22 + 8)));
namespace\__storeI64($l19 + 16, (namespace\__loadI64($l22 + 16)));
namespace\__storeI32($l19 + 24, (namespace\__loadI32($l22 + 24)));
namespace\__storeI64($l18, (namespace\__loadI64($l21)));
namespace\__storeI32($l18 + 8, (namespace\__loadI32($l21 + 8)));
namespace\__storeI64($l8 + 80, $l38);
namespace\__storeI64($l8 + 72, $l10);
namespace\__storeI32($l8 + 68, $l27);
namespace\__storeI32($l8 + 64, $l36);
namespace\__storeF64($l8 + 56, $l32);
namespace\__storeF64($l8 + 48, $l33);
namespace\__storeF64($l8 + 40, $l34);
namespace\__storeF64($l8 + 32, $l35);
namespace\__storeI32($l8 + 116, $l24);
namespace\__storeI32($l17, (namespace\__loadI32($l20)));
namespace\__storeI3216($l17 + 4, (namespace\__loadI3216U($l20 + 4)));
namespace\__storeI3216($l8 + 136, 0);
namespace\__storeI32($l8 + 132, $l9);
namespace\f145(($l8 + 840) & 0xFFFFFFFF, ($l8 + 32) & 0xFFFFFFFF);
continue 1;
B328:
$l37 = $l35 + $l33;
if (((((int)(($l37 <= $l14))) === 0))) { goto B391; }
namespace\__storeI328($l6, 1);
$l40 = (namespace\__loadF64($l7));
if ((($l40 > $l37))) { goto B396; }
if ((($l37 != $l37))) { goto B396; }
if ((($l40 == $l37))) { goto B403; }
$l40 = $l37;
goto B396;
B403:
$l40 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l37))[1]) & (\unpack('q', \pack('e', $l40))[1]))))[1];
B396:
namespace\__storeF64($l7, $l40);
namespace\__storeI64($l19, (namespace\__loadI64($l22)));
namespace\__storeI64($l19 + 8, (namespace\__loadI64($l22 + 8)));
namespace\__storeI64($l19 + 16, (namespace\__loadI64($l22 + 16)));
namespace\__storeI32($l19 + 24, (namespace\__loadI32($l22 + 24)));
namespace\__storeI64($l18, (namespace\__loadI64($l21)));
namespace\__storeI32($l18 + 8, (namespace\__loadI32($l21 + 8)));
namespace\__storeI64($l8 + 80, $l28);
namespace\__storeI64($l8 + 72, 0);
namespace\__storeI32($l8 + 68, $l30);
namespace\__storeI32($l8 + 64, $l31);
namespace\__storeF64($l8 + 56, $l32);
namespace\__storeF64($l8 + 48, $l33);
namespace\__storeF64($l8 + 40, $l34);
namespace\__storeF64($l8 + 32, $l35);
namespace\__storeI32($l8 + 116, $l24);
namespace\__storeI32($l17, (namespace\__loadI32($l20)));
namespace\__storeI3216($l17 + 4, (namespace\__loadI3216U($l20 + 4)));
namespace\__storeI3216($l8 + 136, 0);
namespace\__storeI32($l8 + 132, $l9);
namespace\f145(($l8 + 840) & 0xFFFFFFFF, ($l8 + 32) & 0xFFFFFFFF);
continue 1;
B391:
namespace\f150($l31, 0, $l28);
continue 1;
B72:
$l10 = (namespace\__loadI64(0 + 1299352));
$l38 = $l10 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l38 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l38 + 1) ? $v64 : namespace\__add64($l38, 1)))) | ($l10 & -4294967296));
namespace\f150($l12, ($l12) ? ((($l13 === 0)) ? $l11 : 0) : $l11, $l13);
namespace\__storeI6432(0 + 1299352, $l10);
$t111 = namespace\__loadI32($l2);
$t112 = namespace\__loadI64($l2 + 8);
$t113 = namespace\__loadI64($l2 + 16);
namespace\f150($t111, $t112, $t113);
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l8 + 856)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l8 + 848)));
namespace\__storeI64($l2, (namespace\__loadI64($l8 + 840)));
$__bloodpdfEngineG0 = ($l8 + 864) & 0xFFFFFFFF;
return;
B71:
namespace\f48(1297015819, 17);
namespace\__trap();
B70:
namespace\f150($l36, 0, $l38);
continue 1;
}
}
}
