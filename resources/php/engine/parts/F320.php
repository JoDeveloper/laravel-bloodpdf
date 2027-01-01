<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F320 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l5 = ($__bloodpdfEngineG0 - 656) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = ($l1 + 1472) & 0xFFFFFFFF;
F547::run($l5, $l6, $l3);
$l7 = 0;
$l8 = (namespace\__loadI64($l5));
if (((($l8 & 255) !== 1))) { goto B19; }
$l7 = $l8 & -4294967295;
$l8 = ((F548::run($l6, (((($l8 >> 32) & 4294967295)) & 0xFFFFFFFF), 1248408)) & 1) ? $l7 : 0;
if (((((int)((($l8 & 1) === 0))) === 0))) { goto B18; }
$l7 = $l8;
B19:
$t4 = namespace\__loadI64($l1 + 264);
$l3 = (namespace\__loadI32($l4 + 84));
if (((($l3 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B17; }
namespace\f48(1241537793, 35);
namespace\__trap();
B18:
$l3 = 0;
$t7 = namespace\__loadI64($l1 + 1424);
$l8 = (($l8 >> 32) & 4294967295);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN)))) { goto B40; }
$l3 = (namespace\__loadI32((((namespace\__loadI32($l1 + 1416)) + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B40:
$t11 = namespace\__loadI64($l1 + 264);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t11 ^ \PHP_INT_MIN)))) { goto B16; }
B17:
$l9 = (namespace\__loadI328U((((((namespace\__loadI32($l1 + 256)) + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF)));
$t15 = namespace\__loadI32($l4 + 88);
F111::run(($l5 + 624) & 0xFFFFFFFF, $t15, ($l1 + 2000) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l1 + 3184)) === 0))) { goto B58; }
$l3 = ($l1 + 3176) & 0xFFFFFFFF;
namespace\__zero24($l5 + 600);
$l6 = ($l5 + 24) & 0xFFFFFFFF;
$l8 = 1;
$l10 = (namespace\__loadF64($l5 + 624));
$l11 = (namespace\__loadF64($l5 + 648));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B72; }
F549::run(($l5 + 16) & 0xFFFFFFFF, $l3);
if (((namespace\__loadI328U($l5 + 16)))) { goto B78; }
namespace\__copy($__bloodpdfEngineM, ($l5 + 464) & 0xFFFFFFFF, $l6, 136);
if ((((namespace\__loadI328U($l5 + 597)) === 0))) { goto B83; }
namespace\__storeF64($l5 + 552, (namespace\__loadF64($l5 + 552)) + $l11);
namespace\__storeF64($l5 + 560, (namespace\__loadF64($l5 + 560)) + $l10);
B83:
F550::run(($l5 + 600) & 0xFFFFFFFF, ($l5 + 464) & 0xFFFFFFFF);
B78:
$l8 = (namespace\__loadI64($l1 + 3184));
continue 1;
}
B72:
namespace\__storeI64($l5 + 456, (namespace\__loadI64($l1 + 3048)));
namespace\__storeI64($l5 + 448, (namespace\__loadI64($l1 + 3040)));
namespace\__storeI64($l5 + 440, (namespace\__loadI64($l1 + 3032)));
namespace\__storeI64($l5 + 432, (namespace\__loadI64($l1 + 3024)));
F551::run($l1, $l2, ($l5 + 600) & 0xFFFFFFFF, ($l5 + 432) & 0xFFFFFFFF, (int)((($l9 & 255) !== 0)), 0, 16, ($l4 + 32) & 0xFFFFFFFF);
B58:
$l12 = (namespace\__loadI64($l1 + 3208));
if ((($l12 === 0))) { goto B109; }
namespace\__storeI64($l1 + 3208, 0);
$l4 = (namespace\__loadI32($l1 + 3200));
namespace\__storeI64($l1 + 3200, 0);
$l13 = (namespace\__loadI64($l1 + 3216));
namespace\__storeI64($l1 + 3216, 0);
$l10 = (namespace\__loadF64($l5 + 624));
$l11 = (namespace\__loadF64($l5 + 648));
$l6 = (int)((($l9 & 255) !== 0));
$l8 = $l12;
$l3 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B128; }
namespace\__copy($__bloodpdfEngineM, ($l5 + 160) & 0xFFFFFFFF, $l3, 136);
if ((($l13 !== 0))) { goto B134; }
F552::run(($l5 + 160) & 0xFFFFFFFF);
B134:
namespace\__copy($__bloodpdfEngineM, ($l5 + 296) & 0xFFFFFFFF, ($l5 + 160) & 0xFFFFFFFF, 136);
if ((((namespace\__loadI328U($l5 + 429)) !== 1))) { goto B140; }
namespace\__storeF64($l5 + 384, (namespace\__loadF64($l5 + 384)) + $l11);
namespace\__storeF64($l5 + 392, (namespace\__loadF64($l5 + 392)) + $l10);
B140:
F553::run($l1, $l2, ($l5 + 296) & 0xFFFFFFFF, $l6);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l3 = ($l3 + 136) & 0xFFFFFFFF;
F172::run(($l5 + 296) & 0xFFFFFFFF);
continue 1;
}
B128:
$l8 = (namespace\__loadI64(0 + 1298840));
$l14 = $l8 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l14 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1)))) | ($l8 & -4294967296));
F322::run($l4, ($l4) ? ((($l13 === 0)) ? $l12 : 0) : $l12, $l13);
namespace\__storeI6432(0 + 1298840, $l8);
B109:
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI64($l0, $l7);
$__bloodpdfEngineG0 = ($l5 + 656) & 0xFFFFFFFF;
return;
B16:
namespace\f48(1241537793, 22);
namespace\__trap();
}
}
