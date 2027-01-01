<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1296 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0;
$l6 = ($__bloodpdfEngineG0 - 848) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
$l8 = 0;
$l9 = (namespace\__loadI64($l2 + 8));
if ((($l9 === 0))) { goto B30; }
namespace\f78($l6, 0, 0, 0, 104, $l9, 0, 2594031639);
$l7 = (namespace\__loadI32($l6));
$l8 = (namespace\__loadI64($l6 + 16));
B30:
namespace\__storeI64($l2 + 8, 0);
$l10 = (namespace\__loadI32($l2));
namespace\__storeI64($l2, 0);
$l11 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l2 + 16, 0);
namespace\__store24($l6 + 824, $l8, 0, $l7);
$l12 = $l3 + (0.01);
$l13 = $l3 + (-0.01);
$l14 = ($l0 + 2776) & 0xFFFFFFFF;
$l15 = ((($l6 + 24) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l16 = ((($l6 + 720) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l17 === $l9))) { goto B62; }
namespace\__copy($__bloodpdfEngineM, ($l6 + 720) & 0xFFFFFFFF, ($l10 + (namespace\__mul32((($l17 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, 104);
if ((($l11 !== 0))) { goto B66; }
F310::run(($l6 + 720) & 0xFFFFFFFF);
B66:
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : namespace\__add64($l17, 1));
$l7 = (namespace\__loadI32($l6 + 816));
$l18 = (namespace\__loadI32($l6 + 804));
$l19 = (namespace\__loadI64($l6 + 768));
$l20 = (namespace\__loadI64($l6 + 760));
$l21 = (namespace\__loadI32($l6 + 756));
$l22 = (namespace\__loadI32($l6 + 752));
$l23 = (namespace\__loadF64($l6 + 744));
$l24 = (namespace\__loadF64($l6 + 736));
$l25 = (namespace\__loadF64($l6 + 728));
$l26 = (namespace\__loadF64($l6 + 720));
$l8 = (namespace\__loadI6416U($l6 + 820));
if ((($l8 === 0))) { goto B92; }
$t20 = namespace\__loadI64($l0 + 736);
if ((!(($l18 ^ \PHP_INT_MIN) < ($t20 ^ \PHP_INT_MIN)))) { goto B61; }
namespace\__storeI64($l6 + 696, 0);
namespace\__storeI64($l6 + 704, 0);
namespace\__storeI64($l6 + 712, 0);
$l27 = (namespace\__loadI328U((((((namespace\__loadI32($l0 + 728)) + ((($l18 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3103) & 0xFFFFFFFF)));
$l28 = (namespace\__loadI328U($l4));
$l29 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B109; }
F1222::run(($l6 + 24) & 0xFFFFFFFF, $l14, $l29);
namespace\__copy($__bloodpdfEngineM, ($l6 + 384) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF, 312);
$l30 = (namespace\__loadF64($l6 + 600));
if ((((((int)(($l30 >= $l13))) & $l28) !== 1))) { goto B116; }
F126::run(($l6 + 384) & 0xFFFFFFFF);
goto B109;
B116:
$t28 = namespace\__loadF64($l6 + 640);
if (((((int)((($l30 + $t28) <= $l12))) === 0))) { goto B124; }
namespace\f134(($l6 + 696) & 0xFFFFFFFF, $l7);
$l28 = 1;
namespace\__storeI328($l4, 1);
$l30 = (namespace\__loadF64($l6 + 640));
$l31 = (namespace\__loadF64($l6 + 600));
F126::run(($l6 + 384) & 0xFFFFFFFF);
namespace\__storeF64($l5, $l31 + $l30);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
B124:
break;
}
$l30 = $l3 - $l30;
if (((((int)(($l30 >= (0.0)))) === 0))) { goto B145; }
if ((($l30 != (0.0)))) { goto B144; }
B145:
$l30 = 0.0;
B144:
F1295::run(($l6 + 360) & 0xFFFFFFFF, $l0, $l1, ($l6 + 384) & 0xFFFFFFFF, $l30, $l27, 0);
F126::run(($l6 + 384) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l6 + 360)) !== 1))) { goto B109; }
$l30 = (namespace\__loadF64($l6 + 376));
$t37 = namespace\__loadI32($l6 + 368);
namespace\f134(($l6 + 696) & 0xFFFFFFFF, $t37);
namespace\__storeF64($l5, $l30);
namespace\__storeI328($l4, 1);
B109:
$l8 = (namespace\__loadI64($l6 + 704));
$l28 = ($l8 & 0xFFFFFFFF);
if ((((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B170; }
$t40 = $l28;
if ($t40 === 0) { goto B174; } elseif ($t40 === 1) { goto B173; } else { goto B174; }
B174:
if ((((namespace\__loadI64($l6 + 712)) === 0))) { goto B178; }
namespace\f85((namespace\__loadI6432U($l6 + 696)));
B178:
namespace\f154($l22, $l20, $l19);
continue 1;
B173:
$l7 = (namespace\__loadI32($l6 + 696));
$l27 = (namespace\__loadI32($l7));
$l28 = 1;
if ((((namespace\__loadI64($l6 + 712)) === 0))) { goto B169; }
namespace\f85($l7);
goto B169;
B170:
$l27 = (namespace\__loadI32($l0 + 2992));
$l32 = (namespace\__loadI32($l6 + 696));
$l7 = $l32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B204; }
$t51 = namespace\__loadI6432U($l7);
$t52 = F1160::run($l14, $t51);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l7 = ($l7 + 4) & 0xFFFFFFFF;
continue 1;
}
B204:
if ((((namespace\__loadI64($l6 + 712)) === 0))) { goto B169; }
namespace\f85($l32);
B169:
$l30 = (namespace\__loadF64($l5));
if (((((int)((($l26 + $l24) > $l30))) === 0))) { goto B221; }
$l24 = $l30 - $l26;
if (((((int)(($l24 >= (0.0)))) === 0))) { goto B226; }
if ((($l24 != (0.0)))) { goto B221; }
B226:
$l24 = 0.0;
B221:
namespace\__storeI64($l15, (namespace\__loadI64($l16)));
namespace\__storeI64($l15 + 8, (namespace\__loadI64($l16 + 8)));
namespace\__storeI64($l15 + 16, (namespace\__loadI64($l16 + 16)));
namespace\__storeI32($l15 + 24, (namespace\__loadI32($l16 + 24)));
namespace\__storeI64($l6 + 72, $l19);
namespace\__storeI64($l6 + 64, $l20);
namespace\__storeI32($l6 + 60, $l21);
namespace\__storeI32($l6 + 56, $l22);
namespace\__storeF64($l6 + 48, $l23);
namespace\__storeF64($l6 + 40, $l24);
namespace\__storeF64($l6 + 32, $l25);
namespace\__storeF64($l6 + 24, $l26);
namespace\__storeI32($l6 + 108, $l18);
namespace\__storeI3216($l6 + 124, $l28);
namespace\__storeI32($l6 + 120, $l27);
namespace\__storeI64($l6 + 112, (namespace\__loadI64($l6 + 808)));
namespace\__storeI3216($l6 + 126, (namespace\__loadI3216U($l6 + 822)));
namespace\f114(($l6 + 824) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
continue 1;
B92:
if ((($l20 === 0))) { goto B261; }
namespace\__storeI64($l6 + 352, $l19);
namespace\__storeI64($l6 + 344, $l20);
namespace\__storeI32($l6 + 340, $l21);
namespace\__storeI32($l6 + 336, $l22);
F1296::run($l0, $l1, ($l6 + 336) & 0xFFFFFFFF, $l3, $l4, $l5);
$l29 = (namespace\__loadI64($l6 + 352));
$l22 = (namespace\__loadI32($l6 + 340));
$l28 = (namespace\__loadI32($l6 + 336));
$l8 = (namespace\__loadI64($l6 + 344));
namespace\f154(0, 0, 0);
if ((($l8 === 0))) { goto B60; }
$l30 = (namespace\__loadF64($l5));
if (((((int)((($l26 + $l24) > $l30))) === 0))) { goto B280; }
$l24 = $l30 - $l26;
if (((((int)(($l24 >= (0.0)))) === 0))) { goto B285; }
if ((($l24 != (0.0)))) { goto B280; }
B285:
$l24 = 0.0;
B280:
namespace\__storeI64($l15, (namespace\__loadI64($l16)));
namespace\__storeI64($l15 + 8, (namespace\__loadI64($l16 + 8)));
namespace\__storeI64($l15 + 16, (namespace\__loadI64($l16 + 16)));
namespace\__storeI32($l15 + 24, (namespace\__loadI32($l16 + 24)));
namespace\__storeI64($l6 + 72, $l29);
namespace\__storeI64($l6 + 64, $l8);
namespace\__storeI32($l6 + 60, $l22);
namespace\__storeI32($l6 + 56, $l28);
namespace\__storeF64($l6 + 48, $l23);
namespace\__storeF64($l6 + 40, $l24);
namespace\__storeF64($l6 + 32, $l25);
namespace\__storeF64($l6 + 24, $l26);
namespace\__storeI32($l6 + 108, $l18);
namespace\__storeI3216($l6 + 124, 0);
namespace\__storeI32($l6 + 120, $l7);
namespace\__storeI64($l6 + 112, (namespace\__loadI64($l6 + 808)));
namespace\__storeI3216($l6 + 126, (namespace\__loadI3216U($l6 + 822)));
namespace\f114(($l6 + 824) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
continue 1;
B261:
$l30 = $l26 + $l24;
if (((((int)(($l30 <= $l12))) === 0))) { goto B320; }
namespace\__storeI328($l4, 1);
$l31 = (namespace\__loadF64($l5));
if ((($l31 > $l30))) { goto B325; }
if ((($l30 != $l30))) { goto B325; }
if ((($l31 == $l30))) { goto B332; }
$l31 = $l30;
goto B325;
B332:
$l31 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l30))[1]) & (\unpack('q', \pack('e', $l31))[1]))))[1];
B325:
namespace\__storeF64($l5, $l31);
namespace\__storeI64($l15, (namespace\__loadI64($l16)));
namespace\__storeI64($l15 + 8, (namespace\__loadI64($l16 + 8)));
namespace\__storeI64($l15 + 16, (namespace\__loadI64($l16 + 16)));
namespace\__storeI32($l15 + 24, (namespace\__loadI32($l16 + 24)));
namespace\__storeI64($l6 + 72, $l19);
namespace\__storeI64($l6 + 64, 0);
namespace\__storeI32($l6 + 60, $l21);
namespace\__storeI32($l6 + 56, $l22);
namespace\__storeF64($l6 + 48, $l23);
namespace\__storeF64($l6 + 40, $l24);
namespace\__storeF64($l6 + 32, $l25);
namespace\__storeF64($l6 + 24, $l26);
namespace\__storeI32($l6 + 108, $l18);
namespace\__storeI3216($l6 + 124, 0);
namespace\__storeI32($l6 + 120, $l7);
namespace\__storeI64($l6 + 112, (namespace\__loadI64($l6 + 808)));
namespace\__storeI3216($l6 + 126, (namespace\__loadI3216U($l6 + 822)));
namespace\f114(($l6 + 824) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
continue 1;
B320:
namespace\f154($l22, 0, $l19);
continue 1;
B62:
$l8 = (namespace\__loadI64(0 + 1299160));
$l29 = $l8 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l29 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1)))) | ($l8 & -4294967296));
namespace\f154($l10, ($l10) ? ((($l11 === 0)) ? $l9 : 0) : $l9, $l11);
namespace\__storeI6432(0 + 1299160, $l8);
$t93 = namespace\__loadI32($l2);
$t94 = namespace\__loadI64($l2 + 8);
$t95 = namespace\__loadI64($l2 + 16);
namespace\f154($t93, $t94, $t95);
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l6 + 840)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l6 + 832)));
namespace\__storeI64($l2, (namespace\__loadI64($l6 + 824)));
$__bloodpdfEngineG0 = ($l6 + 848) & 0xFFFFFFFF;
return;
B61:
namespace\f48(1297015819, 14);
namespace\__trap();
B60:
namespace\f154($l28, 0, $l29);
continue 1;
}
}
}
