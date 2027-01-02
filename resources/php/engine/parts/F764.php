<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F764 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l14 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l14;
$l15 = (namespace\__loadI64($l0 + 1592));
$l16 = (namespace\__loadI32($l1 + 84));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B32; }
$l17 = (namespace\__loadI32($l0 + 3448));
$l18 = (namespace\__loadI32($l0 + 1584));
$l19 = (namespace\__loadI328U((($l18 + ((($l16 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3109));
$t6 = namespace\__loadI32($l0 + 2840);
$l20 = (namespace\__loadI64($l0 + 2848));
$l16 = (($l20 === 0)) ? 1299584 : $t6;
F446::run($l14, $l1, ($l0 + 2192) & 0xFFFFFFFF, $l16, $l20);
$l21 = ($l17 + 1) & 0xFFFFFFFF;
$l22 = (int)(($l21 === 0));
$l23 = (F669::run($l1, $l18, $l15, $l16, $l20));
if (((($l23 & 1) === 0))) { goto B53; }
if (($l22)) { goto B31; }
$l22 = ((namespace\__loadI32($l0 + 2864)) + 916) & 0xFFFFFFFF;
$l24 = namespace\__sub64(0, (((($l3 > $l21)) ? $l3 : $l21)));
$l25 = (namespace\__loadF64($l0 + 3368));
$l26 = (namespace\__loadF64($l0 + 3384));
$l27 = (namespace\__loadF64($l0 + 3376));
$l28 = (namespace\__loadI64($l0 + 2872));
$l29 = $l17;
$l30 = $l3;
$l20 = $l30;
$l31 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = (\is_int($v64 = $l20 + -1) ? $v64 : namespace\__add64($l20, -1));
$l32 = namespace\__sub64(0, (((($l28 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))) ? $l20 : $l28));
$l18 = ($l22 + (namespace\__mul32((($l20 & 0xFFFFFFFF)), 920))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l16 = $l18;
$l20 = $l15;
if (((((\is_int($v64 = $l24 + $l20) ? $v64 : namespace\__add64($l24, $l20))) === -1))) { goto B52; }
if (((((\is_int($v64 = $l32 + $l20) ? $v64 : namespace\__add64($l32, $l20))) === -1))) { goto B30; }
$l18 = ($l16 + 920) & 0xFFFFFFFF;
$l15 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
if (((namespace\__loadI328U($l16)))) { continue 1; }
break;
}
$l33 = (($l15 === $l30)) ? $l4 : $l27;
$l34 = $l25;
if ((($l15 === $l29))) { goto B97; }
$l34 = (namespace\__loadF64((($l16 + 4294966380) & 0xFFFFFFFF) + 856)) - $l26;
B97:
$l34 = $l34 - $l33;
if (((((int)(($l34 >= (0.0)))) === 0))) { goto B104; }
if ((($l34 != (0.0)))) { goto B103; }
B104:
$l34 = 0.0;
B103:
$l20 = (\is_int($v64 = $l20 + 2) ? $v64 : namespace\__add64($l20, 2));
$l31 = $l31 + $l34;
continue 1;
}
B53:
if (($l22)) { goto B29; }
$l29 = $l17;
$l30 = $l3;
$l31 = 0.0;
B52:
$l20 = ((($l13 > $l3)) ? $l13 : $l3);
$l35 = $l21;
$l36 = (namespace\__loadF64($l14 + 16));
$l37 = (namespace\__loadF64($l14));
$l38 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l32 = ((($l35 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))) ? $l20 : $l35;
$l15 = (namespace\__loadI64($l0 + 2872));
$l28 = ((($l15 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))) ? $l20 : $l15;
$t28 = namespace\__loadI32($l0 + 2864);
$l18 = ($l20 & 0xFFFFFFFF);
$l16 = ((($t28 + ((($l18 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF;
$l27 = (namespace\__loadF64($l0 + 3368));
$l26 = (namespace\__loadF64($l0 + 3384));
$l33 = (namespace\__loadF64($l0 + 3376));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l32 === $l20))) { goto B146; }
if ((($l28 === $l20))) { goto B28; }
$l15 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
if (((namespace\__loadI328U((($l16 + 316) & 0xFFFFFFFF))))) { goto B155; }
$l13 = (int)(($l30 === $l20));
$l25 = ($l13) ? $l4 : $l33;
$l34 = $l27;
$l22 = (int)(($l29 === $l20));
if (($l22)) { goto B162; }
$l34 = (namespace\__loadF64((($l16 + 256) & 0xFFFFFFFF))) - $l26;
B162:
$l34 = $l34 - $l25;
if (((((int)(($l34 >= (0.0)))) === 0))) { goto B170; }
if ((($l34 != (0.0)))) { goto B169; }
B170:
$l34 = 0.0;
B169:
$l24 = (\is_int($v64 = $l20 - $l30) ? $v64 : namespace\__sub64($l20, $l30));
if (((($l20 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B27; }
if ((!(($l24 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B183; }
$l20 = (namespace\__loadI64((($l6 + (((($l24 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
goto B182;
B183:
$l20 = ($l13) ? $l5 : 0;
B182:
$l21 = 0;
if (((($l10 & 1) === 0))) { goto B193; }
$t44 = namespace\__loadI64($l16);
$l21 = (int)((($l20 ^ \PHP_INT_MIN) < ($t44 ^ \PHP_INT_MIN)));
B193:
if ((($l34 > (0.0)))) { goto B154; }
if (($l21)) { goto B154; }
B155:
$l16 = ($l16 + 920) & 0xFFFFFFFF;
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l20 = $l15;
continue 1;
B154:
break;
}
F820::run($l0, $l1, $l37, $l36, $l2, $l18, $l25, $l34, $l20, $l8, $l9, $l10, $l19, $l13 | $l19, $l22 | $l19, $l11, $l12, (int)(($l17 > $l3)), $l23, $l38, $l31);
$l38 = $l38 + $l34;
$l20 = $l15;
continue 1;
B146:
break;
}
$__bloodpdfEngineG0 = ($l14 + 32) & 0xFFFFFFFF;
return;
B32:
namespace\f48(635111366, 4);
namespace\__trap();
B31:
namespace\f45(635111366, 35);
namespace\__trap();
B30:
namespace\f48(635111366, 43);
namespace\__trap();
B29:
namespace\f45(635111366, 94);
namespace\__trap();
B28:
namespace\f48(635111366, 102);
namespace\__trap();
B27:
namespace\f45(635111366, 139);
namespace\__trap();
}
}
