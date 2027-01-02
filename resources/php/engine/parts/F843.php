<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F843 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l4 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ($l0 + 2840) & 0xFFFFFFFF;
$l6 = ($l0 + 1944) & 0xFFFFFFFF;
$l7 = (namespace\__loadI64($l1 + 16));
$l8 = $l3 & 1;
$l9 = (namespace\__loadI64($l1 + 8));
$l10 = $l9;
$l11 = (namespace\__loadI32($l1));
$l1 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B21; }
namespace\__copy($__bloodpdfEngineM, $l4, $l1, 112);
if ((($l7 !== 0))) { goto B27; }
F424::run($l4);
B27:
namespace\__copy($__bloodpdfEngineM, ($l4 + 112) & 0xFFFFFFFF, $l4, 112);
$t5 = namespace\__loadI64($l0 + 2328);
$l3 = (namespace\__loadI32($l4 + 200));
if ((!(($l3 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN)))) { goto B20; }
$l3 = ((namespace\__loadI32($l0 + 2320)) + ((($l3 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l12 = (namespace\__loadF64($l3 + 16));
$l13 = 0.0;
$l14 = (namespace\__loadF64($l3));
if (((((int)(($l14 >= (0.0)))) === 0))) { goto B43; }
$l13 = $l14;
if ((($l14 != (0.0)))) { goto B43; }
$l13 = 0.0;
B43:
if (((((int)(($l12 >= (0.0)))) === 0))) { goto B54; }
if ((($l12 != (0.0)))) { goto B53; }
B54:
$l12 = 0.0;
B53:
$l14 = (namespace\__loadF64($l4 + 136));
if ((($l8 === 0))) { goto B64; }
$t17 = namespace\f440($l0);
if (((((int)((($l13 + $l14) > ($t17 + (0.02))))) === 0))) { goto B64; }
if (((namespace\__loadI328U($l0 + 3494)) & 1)) { goto B64; }
F453::run($l0);
B64:
$l3 = (namespace\__loadI32($l0 + 3448));
$t22 = F611::run($l0);
$t23 = F443::run($l0);
$t24 = namespace\__loadF64($l0 + 3368);
$t25 = namespace\__loadF64($l4 + 120);
F612::run(($l4 + 112) & 0xFFFFFFFF, $l2 + $t22, ($l13 + ($t23 + $t24)) - $t25, $l6, $l5);
F613::run($l0, ($l4 + 112) & 0xFFFFFFFF, $l3);
F614::run($l0, $l3, ($l4 + 112) & 0xFFFFFFFF);
$t26 = namespace\__loadF64($l0 + 3368);
namespace\__storeF64($l0 + 3368, $l12 + ($l14 + ($l13 + $t26)));
if (((((int)(($l14 > (0.0)))) === 0))) { goto B86; }
namespace\__storeI328($l0 + 3494, 0);
B86:
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l1 = ($l1 + 112) & 0xFFFFFFFF;
continue 1;
}
B21:
$l10 = (namespace\__loadI64(0 + 1299352));
$l15 = $l10 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l15 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1)))) | ($l10 & -4294967296));
namespace\f150($l11, ($l11) ? ((($l7 === 0)) ? $l9 : 0) : $l9, $l7);
namespace\__storeI6432(0 + 1299352, $l10);
$__bloodpdfEngineG0 = ($l4 + 224) & 0xFFFFFFFF;
return;
B20:
namespace\f48(914711209, 3);
namespace\__trap();
}
}
