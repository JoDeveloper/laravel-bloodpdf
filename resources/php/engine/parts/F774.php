<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F774 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = (namespace\__loadI64((($l1 + 3032) & 0xFFFFFFFF)));
if (((((int)(($l7 === 0))) === 0))) { goto B19; }
namespace\__storeI328($l0 + 24, 0);
namespace\__storeI64($l0 + 16, $l5);
namespace\__storeF64($l0 + 8, $l4);
namespace\__storeF64($l0, $l3);
goto B18;
B19:
namespace\__zero24($l6);
$t2 = namespace\__loadI32($l1 + 2616);
$l8 = (namespace\__loadI64($l1 + 2624));
F801::run($l2, (($l8 === 0)) ? 1299392 : $t2, $l8, $l6, 0);
$l9 = (namespace\__loadI32($l6));
$l10 = (namespace\__loadI64($l6 + 8));
if ((($l10 !== 0))) { goto B40; }
namespace\__storeI328($l0 + 24, 0);
namespace\__storeI64($l0 + 16, $l5);
namespace\__storeF64($l0 + 8, $l4);
namespace\__storeF64($l0, $l3);
goto B39;
B40:
$t7 = namespace\__loadI64($l1 + 2648);
$l2 = (namespace\__loadI32($l1 + 3224));
if ((!(($l2 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN)))) { goto B17; }
$l11 = (($l10 === 0)) ? 1299392 : $l9;
$l2 = ((namespace\__loadI32($l1 + 2640)) + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t11 = namespace\__loadF64($l2 + 824);
$t12 = namespace\__loadF64($l2 + 856);
F792::run(($l6 + 24) & 0xFFFFFFFF, $l2, $t11, $t12);
$l12 = ($l1 + 2144) & 0xFFFFFFFF;
$l3 = (F793::run(($l6 + 24) & 0xFFFFFFFF));
$l13 = (namespace\__loadF64($l6 + 96)) + (0.5);
$l14 = 0;
$l15 = (int)((((namespace\__loadI328U($l6 + 88)) & 255) === 1));
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l16 = $l15 & ((int)(($l5 !== 0)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = ($l11 + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l8))) { goto B74; }
$l17 = (namespace\__loadI32($l2));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B83; }
$l17 = ((namespace\__loadI32($l1 + 3024)) + ((($l17 * 232) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l17)))) { goto B82; }
B83:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l2 = ($l2 + 4) & 0xFFFFFFFF;
continue 1;
B82:
break;
}
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l14 = ((int)(((namespace\__loadI328U($l17 + 225)) === 2))) | $l14;
$t23 = F798::run(($l17 + 8) & 0xFFFFFFFF, $l12);
$l18 = $l4 + $t23;
if (($l16 & ((int)(($l18 > $l13))))) { continue 1; }
break;
}
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
if ((($l5 === 0))) { goto B16; }
$l4 = $l18;
continue 1;
B74:
break;
}
namespace\__storeI64($l0 + 16, $l5);
namespace\__storeF64($l0 + 8, $l4);
namespace\__storeI328($l0 + 24, $l14 & 1);
namespace\__storeF64($l0, (($l5 === 0)) ? (0.0) : ($l3 + $l4));
B39:
if ((((namespace\__loadI64($l6 + 16)) === 0))) { goto B18; }
namespace\f85($l9);
B18:
$__bloodpdfEngineG0 = ($l6 + 176) & 0xFFFFFFFF;
return;
B17:
namespace\f48(1376284391, 16);
namespace\__trap();
B16:
namespace\f45(1376284391, 105);
namespace\__trap();
}
}
