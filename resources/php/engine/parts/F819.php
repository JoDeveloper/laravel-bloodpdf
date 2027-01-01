<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F819 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l4 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ($l0 + 2616) & 0xFFFFFFFF;
$l6 = ($l0 + 1896) & 0xFFFFFFFF;
$l7 = (namespace\__loadI64($l1 + 16));
$l8 = $l3 & 1;
$l9 = (namespace\__loadI64($l1 + 8));
$l10 = $l9;
$l11 = (namespace\__loadI32($l1));
$l1 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B21; }
namespace\__copy($__bloodpdfEngineM, $l4, $l1, 104);
if ((($l7 !== 0))) { goto B27; }
F329::run($l4);
B27:
namespace\__copy($__bloodpdfEngineM, ($l4 + 104) & 0xFFFFFFFF, $l4, 104);
$t5 = namespace\__loadI64($l0 + 2280);
$l3 = (namespace\__loadI32($l4 + 192));
if ((!(($l3 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN)))) { goto B20; }
$l3 = ((namespace\__loadI32($l0 + 2272)) + ((($l3 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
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
$l14 = (namespace\__loadF64($l4 + 128));
if ((($l8 === 0))) { goto B64; }
$t17 = namespace\f414($l0);
if (((((int)((($l13 + $l14) > ($t17 + (0.02))))) === 0))) { goto B64; }
if (((namespace\__loadI328U($l0 + 3254)) & 1)) { goto B64; }
F417::run($l0);
B64:
$l3 = (namespace\__loadI32($l0 + 3208));
$t22 = F555::run($l0);
$t23 = F408::run($l0);
$t24 = namespace\__loadF64($l0 + 3144);
$t25 = namespace\__loadF64($l4 + 112);
F556::run(($l4 + 104) & 0xFFFFFFFF, $l2 + $t22, ($l13 + ($t23 + $t24)) - $t25, $l6, $l5);
F557::run($l0, ($l4 + 104) & 0xFFFFFFFF, $l3);
F558::run($l0, $l3, ($l4 + 104) & 0xFFFFFFFF);
$t26 = namespace\__loadF64($l0 + 3144);
namespace\__storeF64($l0 + 3144, $l12 + ($l14 + ($l13 + $t26)));
if (((((int)(($l14 > (0.0)))) === 0))) { goto B86; }
namespace\__storeI328($l0 + 3254, 0);
B86:
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
}
B21:
$l10 = (namespace\__loadI64(0 + 1298456));
$l15 = $l10 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l15 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1)))) | ($l10 & -4294967296));
namespace\f153($l11, ($l11) ? ((($l7 === 0)) ? $l9 : 0) : $l9, $l7);
namespace\__storeI6432(0 + 1298456, $l10);
$__bloodpdfEngineG0 = ($l4 + 208) & 0xFFFFFFFF;
return;
B20:
namespace\f48(914711209, 3);
namespace\__trap();
}
}
