<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1460 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0;
$l8 = ($__bloodpdfEngineG0 - 848) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
namespace\__zero24($l8 + 824);
$l9 = $l3 + (-0.01);
$l10 = $l3 + (0.01);
$l11 = ($l0 + 2776) & 0xFFFFFFFF;
$l12 = ($l8 + 130) & 0xFFFFFFFF;
$l13 = ($l8 + 112) & 0xFFFFFFFF;
$l14 = ($l8 + 80) & 0xFFFFFFFF;
$l15 = ($l8 + 32) & 0xFFFFFFFF;
$l16 = (namespace\__loadI64($l2 + 8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 0))) { goto B51; }
$t2 = namespace\__loadI32($l2);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
namespace\__copy($__bloodpdfEngineM, ($l8 + 24) & 0xFFFFFFFF, ($t2 + (namespace\__mul32((($l16 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF, 112);
F424::run(($l8 + 24) & 0xFFFFFFFF);
namespace\__storeI64($l8 + 800, (namespace\__loadI64($l15)));
namespace\__storeI64($l8 + 808, (namespace\__loadI64($l15 + 8)));
namespace\__storeI64($l8 + 816, (namespace\__loadI64($l15 + 16)));
namespace\__storeI64($l8 + 768, (namespace\__loadI64($l14)));
namespace\__storeI64($l8 + 776, (namespace\__loadI64($l14 + 8)));
namespace\__storeI64($l8 + 784, (namespace\__loadI64($l14 + 16)));
namespace\__storeI32($l8 + 792, (namespace\__loadI32($l14 + 24)));
$l17 = (namespace\__loadF64($l8 + 24));
$l18 = (namespace\__loadI32($l8 + 56));
$l19 = (namespace\__loadI32($l8 + 60));
$l20 = (namespace\__loadI64($l8 + 64));
$l21 = (namespace\__loadI64($l8 + 72));
namespace\__storeI64($l8 + 752, (namespace\__loadI64($l13)));
namespace\__storeI32($l8 + 760, (namespace\__loadI32($l13 + 8)));
namespace\__storeI32($l8 + 744, (namespace\__loadI32($l12)));
namespace\__storeI3216($l8 + 748, (namespace\__loadI3216U($l12 + 4)));
$t19 = namespace\__loadI64($l0 + 736);
$l22 = (namespace\__loadI32($l8 + 108));
if ((!(($l22 ^ \PHP_INT_MIN) < ($t19 ^ \PHP_INT_MIN)))) { goto B48; }
$l23 = (namespace\__loadI3216U($l8 + 128));
$l24 = $l5;
$l25 = $l4;
$l26 = (namespace\__loadI32($l0 + 776));
if ((($l22 === $l26))) { goto B99; }
$l27 = ((namespace\__loadI32($l0 + 728)) + ((($l22 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l25 = (namespace\__loadF64($l27 + 2856));
$l24 = (namespace\__loadI328U($l27 + 3127));
B99:
$l27 = (namespace\__loadI32($l8 + 124));
if ((($l23 === 0))) { goto B50; }
$l28 = $l23;
namespace\__zero24($l8 + 720);
$l29 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l23 = ((($l27 + $l23) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l27 = (namespace\__loadI328U($l6));
$l30 = (namespace\__loadF64($l7));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l31 = (int)(($l28 === 0));
if (($l31)) { goto B125; }
F1285::run(($l8 + 24) & 0xFFFFFFFF, $l11, (\is_int($v64 = $l29 + $l28) ? $v64 : namespace\__add64($l29, $l28)));
namespace\__copy($__bloodpdfEngineM, ($l8 + 408) & 0xFFFFFFFF, ($l8 + 24) & 0xFFFFFFFF, 312);
$l32 = $l25;
if ((($l22 !== $l26))) { goto B134; }
$l32 = $l25;
$l33 = (namespace\__loadF64($l8 + 656));
if ((($l33 == (0.0)))) { goto B134; }
$l32 = $l33;
B134:
$l33 = (namespace\__loadF64($l8 + 624));
$t37 = namespace\__loadF64($l8 + 664);
$l34 = $l33 + $t37;
if ((((((int)(($l34 <= $l10))) & $l27) !== 1))) { goto B144; }
F120::run(($l8 + 408) & 0xFFFFFFFF);
goto B125;
B144:
if (((((int)(($l33 >= $l9))) === 0))) { goto B154; }
namespace\f128(($l8 + 720) & 0xFFFFFFFF, $l23);
namespace\__storeI328($l6, 1);
$l33 = (namespace\__loadF64($l8 + 624));
F120::run(($l8 + 408) & 0xFFFFFFFF);
if ((($l30 < $l33))) { goto B162; }
if ((($l33 != $l33))) { goto B162; }
if ((($l30 == $l33))) { goto B167; }
$l30 = $l33;
goto B162;
B167:
$l30 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l33))[1]) | (\unpack('q', \pack('e', $l30))[1]))))[1];
B162:
namespace\__storeF64($l7, $l30);
$l28 = (\is_int($v64 = $l28 + -1) ? $v64 : namespace\__add64($l28, -1));
$l23 = ($l23 + 4294967295) & 0xFFFFFFFF;
$l27 = 1;
continue 1;
B154:
break;
}
$l33 = $l34 - $l3;
if (((((int)(($l33 >= (0.0)))) === 0))) { goto B184; }
if ((($l33 != (0.0)))) { goto B183; }
B184:
$l33 = 0.0;
B183:
F1458::run(($l8 + 384) & 0xFFFFFFFF, $l0, $l1, ($l8 + 408) & 0xFFFFFFFF, $l33, $l32, $l24, 1);
F120::run(($l8 + 408) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l8 + 384)) !== 1))) { goto B125; }
$l33 = (namespace\__loadF64($l8 + 400));
$t49 = namespace\__loadI32($l8 + 392);
namespace\f128(($l8 + 720) & 0xFFFFFFFF, $t49);
namespace\__storeI328($l6, 1);
if ((($l30 < $l33))) { goto B203; }
if ((($l33 != $l33))) { goto B203; }
if ((($l30 == $l33))) { goto B208; }
$l30 = $l33;
goto B203;
B208:
$l30 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l33))[1]) | (\unpack('q', \pack('e', $l30))[1]))))[1];
B203:
namespace\__storeF64($l7, $l30);
B125:
$l29 = (namespace\__loadI64($l8 + 728));
if ((($l29 === 0))) { goto B220; }
$l27 = (namespace\__loadI32($l8 + 720));
$l23 = ((($l27 + (((($l29 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l35 = (namespace\__loadI64($l0 + 2992));
$l28 = $l29;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l28 === 0))) { goto B219; }
$t58 = namespace\__loadI6432U($l23);
$t59 = F1223::run($l11, $t58);
$l23 = ($l23 + 4294967292) & 0xFFFFFFFF;
$l28 = (\is_int($v64 = $l28 + -1) ? $v64 : namespace\__add64($l28, -1));
continue 1;
}
B220:
if ((((namespace\__loadI64($l8 + 736)) === 0))) { goto B242; }
namespace\f80((namespace\__loadI6432U($l8 + 720)));
B242:
namespace\f150($l18, $l20, $l21);
goto B218;
B219:
$l23 = ($l35 & 0xFFFFFFFF);
if ((((namespace\__loadI64($l8 + 736)) === 0))) { goto B253; }
namespace\f80($l27);
B253:
namespace\__storeI64($l15, (namespace\__loadI64($l8 + 800)));
namespace\__storeI64($l15 + 8, (namespace\__loadI64($l8 + 808)));
namespace\__storeI64($l15 + 16, (namespace\__loadI64($l8 + 816)));
namespace\__storeI64($l14, (namespace\__loadI64($l8 + 768)));
namespace\__storeI64($l14 + 8, (namespace\__loadI64($l8 + 776)));
namespace\__storeI64($l14 + 16, (namespace\__loadI64($l8 + 784)));
namespace\__storeI32($l14 + 24, (namespace\__loadI32($l8 + 792)));
namespace\__storeF64($l8 + 24, $l17);
namespace\__storeI64($l8 + 72, $l21);
namespace\__storeI64($l8 + 64, $l20);
namespace\__storeI32($l8 + 60, $l19);
namespace\__storeI32($l8 + 56, $l18);
namespace\__storeI64($l13, (namespace\__loadI64($l8 + 752)));
namespace\__storeI32($l13 + 8, (namespace\__loadI32($l8 + 760)));
namespace\__storeI32($l12, (namespace\__loadI32($l8 + 744)));
namespace\__storeI3216($l12 + 4, (namespace\__loadI3216U($l8 + 748)));
namespace\__storeI32($l8 + 108, $l22);
namespace\__storeI32($l8 + 124, $l23);
namespace\__storeI6416($l8 + 128, $l29);
namespace\__storeI64($l8 + 800, 0);
namespace\__storeI64($l8 + 808, 0);
namespace\__storeI64($l8 + 816, 0);
namespace\__storeI64($l8 + 768, 0);
namespace\__storeI64($l8 + 776, 0);
namespace\__storeI64($l8 + 784, 0);
namespace\__storeI32($l8 + 792, 0);
namespace\__storeI64($l8 + 752, 0);
namespace\__storeI32($l8 + 760, 0);
namespace\__storeI3216($l8 + 748, 0);
namespace\__storeI32($l8 + 744, 0);
namespace\f145(($l8 + 824) & 0xFFFFFFFF, ($l8 + 24) & 0xFFFFFFFF);
B218:
if (($l31)) { continue 1; }
B51:
$l28 = 0;
$l23 = 0;
$l16 = 0;
$l29 = (namespace\__loadI64($l8 + 832));
if ((($l29 === 0))) { goto B308; }
namespace\f73($l8, 0, 0, 0, 112, $l29, 0, 1546488243);
$l23 = (namespace\__loadI32($l8));
$l16 = (namespace\__loadI64($l8 + 16));
$l28 = $l29;
B308:
namespace\__store24($l8 + 336, $l16, 0, $l23);
$l11 = (namespace\__loadI32($l8 + 824));
$l23 = ((((namespace\__mul32((($l29 & 0xFFFFFFFF)), 112)) + $l11) & 0xFFFFFFFF) + 4294967184) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l28 === 0))) { goto B49; }
namespace\__copy($__bloodpdfEngineM, ($l8 + 24) & 0xFFFFFFFF, $l23, 112);
$l23 = ($l23 + 4294967184) & 0xFFFFFFFF;
$l28 = (\is_int($v64 = $l28 + -1) ? $v64 : namespace\__add64($l28, -1));
F424::run(($l8 + 24) & 0xFFFFFFFF);
namespace\f145(($l8 + 336) & 0xFFFFFFFF, ($l8 + 24) & 0xFFFFFFFF);
continue 1;
}
B50:
if ((($l20 === 0))) { goto B339; }
namespace\__storeI64($l8 + 376, $l21);
namespace\__storeI64($l8 + 368, $l20);
namespace\__storeI32($l8 + 364, $l19);
namespace\__storeI32($l8 + 360, $l18);
F1460::run($l0, $l1, ($l8 + 360) & 0xFFFFFFFF, $l3, $l25, $l24, $l6, $l7);
namespace\f150(0, 0, 0);
$l28 = (namespace\__loadI64($l8 + 376));
$l23 = (namespace\__loadI32($l8 + 360));
$l29 = (namespace\__loadI64($l8 + 368));
if ((($l29 === 0))) { goto B352; }
$l26 = (namespace\__loadI32($l8 + 364));
namespace\__storeI64($l15, (namespace\__loadI64($l8 + 800)));
namespace\__storeI64($l15 + 8, (namespace\__loadI64($l8 + 808)));
namespace\__storeI64($l15 + 16, (namespace\__loadI64($l8 + 816)));
namespace\__storeI64($l14, (namespace\__loadI64($l8 + 768)));
namespace\__storeI64($l14 + 8, (namespace\__loadI64($l8 + 776)));
namespace\__storeI64($l14 + 16, (namespace\__loadI64($l8 + 784)));
namespace\__storeI32($l14 + 24, (namespace\__loadI32($l8 + 792)));
namespace\__storeF64($l8 + 24, $l17);
namespace\__storeI64($l8 + 72, $l28);
namespace\__storeI64($l8 + 64, $l29);
namespace\__storeI32($l8 + 60, $l26);
namespace\__storeI32($l8 + 56, $l23);
namespace\__storeI64($l13, (namespace\__loadI64($l8 + 752)));
namespace\__storeI32($l13 + 8, (namespace\__loadI32($l8 + 760)));
namespace\__storeI32($l12, (namespace\__loadI32($l8 + 744)));
namespace\__storeI3216($l12 + 4, (namespace\__loadI3216U($l8 + 748)));
namespace\__storeI32($l8 + 108, $l22);
namespace\__storeI32($l8 + 124, $l27);
namespace\__storeI3216($l8 + 128, 0);
namespace\__storeI64($l8 + 800, 0);
namespace\__storeI64($l8 + 808, 0);
namespace\__storeI64($l8 + 816, 0);
namespace\__storeI64($l8 + 768, 0);
namespace\__storeI64($l8 + 776, 0);
namespace\__storeI64($l8 + 784, 0);
namespace\__storeI32($l8 + 792, 0);
namespace\__storeI64($l8 + 752, 0);
namespace\__storeI32($l8 + 760, 0);
namespace\__storeI3216($l8 + 748, 0);
namespace\__storeI32($l8 + 744, 0);
namespace\f145(($l8 + 824) & 0xFFFFFFFF, ($l8 + 24) & 0xFFFFFFFF);
continue 1;
B352:
namespace\f150($l23, 0, $l28);
continue 1;
B339:
if (((((int)(($l17 >= $l9))) === 0))) { goto B406; }
namespace\__storeI328($l6, 1);
$l33 = (namespace\__loadF64($l7));
if ((($l33 < $l17))) { goto B47; }
if ((($l17 != $l17))) { goto B47; }
$l30 = $l17;
if ((($l33 != $l17))) { goto B46; }
$l30 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) | (\unpack('q', \pack('e', $l33))[1]))))[1];
goto B46;
B406:
namespace\f150($l18, 0, $l21);
continue 1;
B49:
$t105 = namespace\__loadI64($l8 + 840);
namespace\f150($l11, $l29, $t105);
$t106 = namespace\__loadI32($l2);
$t107 = namespace\__loadI64($l2 + 8);
$t108 = namespace\__loadI64($l2 + 16);
namespace\f150($t106, $t107, $t108);
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l8 + 352)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l8 + 344)));
namespace\__storeI64($l2, (namespace\__loadI64($l8 + 336)));
$__bloodpdfEngineG0 = ($l8 + 848) & 0xFFFFFFFF;
return;
B48:
namespace\f48(773244121, 33);
namespace\__trap();
B47:
$l30 = $l33;
B46:
namespace\__storeF64($l7, $l30);
namespace\__storeI64($l15, (namespace\__loadI64($l8 + 800)));
namespace\__storeI64($l15 + 8, (namespace\__loadI64($l8 + 808)));
namespace\__storeI64($l15 + 16, (namespace\__loadI64($l8 + 816)));
namespace\__storeI64($l14, (namespace\__loadI64($l8 + 768)));
namespace\__storeI64($l14 + 8, (namespace\__loadI64($l8 + 776)));
namespace\__storeI64($l14 + 16, (namespace\__loadI64($l8 + 784)));
namespace\__storeI32($l14 + 24, (namespace\__loadI32($l8 + 792)));
namespace\__storeF64($l8 + 24, $l17);
namespace\__storeI64($l8 + 72, $l21);
namespace\__storeI64($l8 + 64, 0);
namespace\__storeI32($l8 + 60, $l19);
namespace\__storeI32($l8 + 56, $l18);
namespace\__storeI64($l13, (namespace\__loadI64($l8 + 752)));
namespace\__storeI32($l13 + 8, (namespace\__loadI32($l8 + 760)));
namespace\__storeI32($l12, (namespace\__loadI32($l8 + 744)));
namespace\__storeI3216($l12 + 4, (namespace\__loadI3216U($l8 + 748)));
namespace\__storeI32($l8 + 108, $l22);
namespace\__storeI32($l8 + 124, $l27);
namespace\__storeI3216($l8 + 128, 0);
namespace\__storeI64($l8 + 800, 0);
namespace\__storeI64($l8 + 808, 0);
namespace\__storeI64($l8 + 816, 0);
namespace\__storeI64($l8 + 768, 0);
namespace\__storeI64($l8 + 776, 0);
namespace\__storeI64($l8 + 784, 0);
namespace\__storeI32($l8 + 792, 0);
namespace\__storeI64($l8 + 752, 0);
namespace\__storeI32($l8 + 760, 0);
namespace\__storeI3216($l8 + 748, 0);
namespace\__storeI32($l8 + 744, 0);
namespace\f145(($l8 + 824) & 0xFFFFFFFF, ($l8 + 24) & 0xFFFFFFFF);
continue 1;
}
}
}
