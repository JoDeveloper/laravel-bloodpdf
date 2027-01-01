<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F761 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l4 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ($l0 + 5424) & 0xFFFFFFFF;
$l6 = ($l0 + 4704) & 0xFFFFFFFF;
$t0 = __loadI64($l1 + 16);
$l7 = $t0;
$l8 = $l3 & 1;
$t1 = __loadI64($l1 + 8);
$l9 = $t1;
$l10 = $l9;
$t2 = __loadI32($l1);
$l11 = $t2;
$l1 = $l11;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l10 === 0);
if ($t3) { break 2; }
__copy($__bloodpdfEngineM, $l4, $l1, 104);
do {
$t4 = ($l7 !== 0);
if ($t4) { break 1; }
F332::run($l4);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 104) & 0xFFFFFFFF, $l4, 104);
$t5 = __loadI64($l0 + 5088);
$t6 = __loadI32($l4 + 192);
$l3 = $t6;
$t7 = !__ltu64($l3, $t5);
if ($t7) { break 3; }
$t8 = __loadI32($l0 + 5080);
$l3 = ($t8 + (__mul32($l3, 96))) & 0xFFFFFFFF;
$t9 = __loadF64($l3);
$t10 = F152::run(0.0, $t9);
$l12 = $t10;
$t11 = __loadF64($l3 + 16);
$t12 = F152::run(0.0, $t11);
$l13 = $t12;
$t13 = __loadF64($l4 + 128);
$l14 = $t13;
do {
$t14 = ($l8 === 0);
if ($t14) { break 1; }
$t15 = F417::run($l0);
$t16 = (((int)((($l12 + $l14) > ($t15 + (0.02))))) === 0);
if ($t16) { break 1; }
$t17 = __loadI328U($l0 + 6038);
$t18 = $t17 & 1;
if ($t18) { break 1; }
F420::run($l0);
} while (false);
$t19 = __loadI32($l0 + 5992);
$l3 = $t19;
$t20 = F558::run($l0);
$t21 = F411::run($l0);
$t22 = __loadF64($l0 + 5928);
$t23 = __loadF64($l4 + 112);
F559::run(($l4 + 104) & 0xFFFFFFFF, $l2 + $t20, ($l12 + ($t21 + $t22)) - $t23, $l6, $l5);
F560::run($l0, ($l4 + 104) & 0xFFFFFFFF, $l3);
F561::run($l0, $l3, ($l4 + 104) & 0xFFFFFFFF);
$t24 = __loadF64($l0 + 5928);
__storeF64($l0 + 5928, $l13 + ($l14 + ($l12 + $t24)));
do {
$t25 = (((int)(($l14 > (0.0)))) === 0);
if ($t25) { break 1; }
__storeI328($l0 + 6038, 0);
} while (false);
$l10 = __add64($l10, -1);
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t26 = __loadI64(0 + 1298392);
$l10 = $t26;
$l15 = $l10 & 4294967295;
__storeI64(0 + 1298392, ((($l15 === 4294967295)) ? 4294967295 : (__add64($l15, 1))) | ($l10 & -4294967296));
F154::run($l11, ($l11) ? ((($l7 === 0)) ? $l9 : 0) : $l9, $l7);
__storeI6432(0 + 1298392, $l10);
$__bloodpdfEngineG0 = ($l4 + 208) & 0xFFFFFFFF;
return;
} while (false);
F48::run(914711209, 3);
throw new \RuntimeException('wasm trap: unreachable');
}
}
