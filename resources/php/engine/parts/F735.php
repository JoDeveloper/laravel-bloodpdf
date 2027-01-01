<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F735 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0;
$l32 = 0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l14 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l14;
$t0 = namespace\__loadI64($l0 + 1568);
$l15 = (namespace\__loadI32($l1 + 84));
if ((!(($l15 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B33; }
$l16 = (namespace\__loadI32($l0 + 3224));
$l17 = (namespace\__loadI328U((((((namespace\__loadI32($l0 + 1560)) + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3085) & 0xFFFFFFFF)));
$t6 = namespace\__loadI32($l0 + 2616);
$l18 = (namespace\__loadI64($l0 + 2624));
$l15 = (($l18 === 0)) ? 1299392 : $t6;
F459::run($l14, $l1, ($l0 + 2144) & 0xFFFFFFFF, $l15, $l18);
$l19 = ($l16 + 1) & 0xFFFFFFFF;
$l20 = (int)(($l19 === 0));
$l21 = (F646::run($l1, ($l0 + 1304) & 0xFFFFFFFF, $l15, $l18));
if (((($l21 & 1) === 0))) { goto B52; }
if (($l20)) { goto B32; }
$l22 = ((namespace\__loadI32($l0 + 2640)) + 916) & 0xFFFFFFFF;
$l23 = namespace\__sub64(0, (((($l3 > $l19)) ? $l3 : $l19)));
$l24 = (namespace\__loadF64($l0 + 3144));
$l25 = (namespace\__loadF64($l0 + 3160));
$l26 = (namespace\__loadF64($l0 + 3152));
$l27 = (namespace\__loadI64($l0 + 2648));
$l28 = $l16;
$l29 = $l3;
$l18 = $l29;
$l30 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l31 = (\is_int($v64 = $l18 + -1) ? $v64 : namespace\__add64($l18, -1));
$l32 = namespace\__sub64(0, (((($l27 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN))) ? $l18 : $l27));
$l20 = ($l22 + (namespace\__mul32((($l18 & 0xFFFFFFFF)), 920))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = $l20;
$l18 = $l31;
if (((((\is_int($v64 = $l23 + $l18) ? $v64 : namespace\__add64($l23, $l18))) === -1))) { goto B51; }
if (((((\is_int($v64 = $l32 + $l18) ? $v64 : namespace\__add64($l32, $l18))) === -1))) { goto B31; }
$l20 = ($l15 + 920) & 0xFFFFFFFF;
$l31 = (\is_int($v64 = $l18 + 1) ? $v64 : namespace\__add64($l18, 1));
if (((namespace\__loadI328U($l15)))) { continue 1; }
break;
}
$l33 = (($l31 === $l29)) ? $l4 : $l26;
$l34 = $l24;
if ((($l31 === $l28))) { goto B96; }
$l34 = (namespace\__loadF64((((($l15 + 4294966380) & 0xFFFFFFFF) + 856) & 0xFFFFFFFF))) - $l25;
B96:
$l34 = $l34 - $l33;
if (((((int)(($l34 >= (0.0)))) === 0))) { goto B103; }
if ((($l34 != (0.0)))) { goto B102; }
B103:
$l34 = 0.0;
B102:
$l18 = (\is_int($v64 = $l18 + 2) ? $v64 : namespace\__add64($l18, 2));
$l30 = $l30 + $l34;
continue 1;
}
B52:
if (($l20)) { goto B30; }
$l28 = $l16;
$l29 = $l3;
$l30 = 0.0;
B51:
$l18 = ((($l13 > $l3)) ? $l13 : $l3);
$l35 = $l19;
$l36 = (namespace\__loadF64($l14 + 16));
$l37 = (namespace\__loadF64($l14));
$l38 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l32 = ((($l35 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN))) ? $l18 : $l35;
$l31 = (namespace\__loadI64($l0 + 2648));
$l27 = ((($l31 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN))) ? $l18 : $l31;
$t28 = namespace\__loadI32($l0 + 2640);
$l20 = ($l18 & 0xFFFFFFFF);
$l15 = ((($t28 + ((($l20 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF;
$l26 = (namespace\__loadF64($l0 + 3144));
$l25 = (namespace\__loadF64($l0 + 3160));
$l33 = (namespace\__loadF64($l0 + 3152));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l32 === $l18))) { goto B145; }
if ((($l27 === $l18))) { goto B29; }
$l31 = (\is_int($v64 = $l18 + 1) ? $v64 : namespace\__add64($l18, 1));
if (((namespace\__loadI328U((($l15 + 316) & 0xFFFFFFFF))))) { goto B154; }
$l13 = (int)(($l29 === $l18));
$l24 = ($l13) ? $l4 : $l33;
$l34 = $l26;
$l22 = (int)(($l28 === $l18));
if (($l22)) { goto B161; }
$l34 = (namespace\__loadF64((($l15 + 256) & 0xFFFFFFFF))) - $l25;
B161:
$l34 = $l34 - $l24;
if (((((int)(($l34 >= (0.0)))) === 0))) { goto B169; }
if ((($l34 != (0.0)))) { goto B168; }
B169:
$l34 = 0.0;
B168:
$l23 = (\is_int($v64 = $l18 - $l29) ? $v64 : namespace\__sub64($l18, $l29));
if (((($l18 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B28; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B182; }
$l18 = (namespace\__loadI64((($l6 + (((($l23 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
goto B181;
B182:
$l18 = ($l13) ? $l5 : 0;
B181:
$l19 = 0;
if (((($l10 & 1) === 0))) { goto B192; }
$t44 = namespace\__loadI64($l15);
$l19 = (int)((($l18 ^ \PHP_INT_MIN) < ($t44 ^ \PHP_INT_MIN)));
B192:
if ((($l34 > (0.0)))) { goto B153; }
if (($l19)) { goto B153; }
B154:
$l15 = ($l15 + 920) & 0xFFFFFFFF;
$l20 = ($l20 + 1) & 0xFFFFFFFF;
$l18 = $l31;
continue 1;
B153:
break;
}
F785::run($l0, $l1, $l37, $l36, $l2, $l20, $l24, $l34, $l18, $l8, $l9, $l10, $l17, $l13 | $l17, $l22 | $l17, $l11, $l12, (int)(($l16 > $l3)), $l21, $l38, $l30);
$l38 = $l38 + $l34;
$l18 = $l31;
continue 1;
B145:
break;
}
$__bloodpdfEngineG0 = ($l14 + 32) & 0xFFFFFFFF;
return;
B33:
namespace\f48(635111366, 4);
namespace\__trap();
B32:
namespace\f45(635111366, 35);
namespace\__trap();
B31:
namespace\f48(635111366, 43);
namespace\__trap();
B30:
namespace\f45(635111366, 94);
namespace\__trap();
B29:
namespace\f48(635111366, 102);
namespace\__trap();
B28:
namespace\f45(635111366, 139);
namespace\__trap();
}
}
