<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2331 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0;
$l6 = ($__bloodpdfEngineG0 - 1024) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = (namespace\__loadI6416U($l1 + 100));
if ((($l7 === 0))) { goto B16; }
$l8 = ($l0 + 568) & 0xFFFFFFFF;
$l9 = ($l0 + 632) & 0xFFFFFFFF;
$l10 = ($l0 + 2808) & 0xFFFFFFFF;
$l11 = ($l0 + 1896) & 0xFFFFFFFF;
$l12 = ($l6 + 320) & 0xFFFFFFFF;
$l13 = (namespace\__loadF64($l5 + 8));
$l14 = (namespace\__loadI6432U($l1 + 96));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B16; }
$t5 = namespace\__loadI64($l0 + 2112);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN)))) { goto B16; }
F1161::run(($l6 + 968) & 0xFFFFFFFF, $l11, $l14);
$t7 = namespace\__loadI3216U($l6 + 998);
F142::run(($l6 + 948) & 0xFFFFFFFF, $l11, $t7);
$l1 = (namespace\__loadI3216U($l6 + 956));
if (((((namespace\__loadI3216U($l6 + 960)) & 1) === 0))) { goto B46; }
if ((($l1 < 14))) { goto B46; }
$t12 = namespace\__loadI64($l4 + 32);
if ((!namespace\__ltu64((((\is_int($v64 = $l1 + 4294967282) ? $v64 : namespace\__add64($l1, 4294967282))) & 4294967295), $t12))) { goto B46; }
$l15 = (namespace\f1594((namespace\__loadF64($l6 + 968))));
$l16 = (namespace\__loadF32($l6 + 976));
goto B45;
B46:
$l16 = (namespace\__loadF32($l6 + 976));
$l15 = (namespace\__loadF64($l6 + 968));
if ((($l1 > 13))) { goto B45; }
if (((((F1384::run($l5, $l16, $l15, $l16, $l15)) & 1) === 0))) { goto B43; }
goto B44;
B45:
$l17 = (namespace\__loadF32($l6 + 948));
$t23 = namespace\__loadF32($l6 + 980);
if (((((F1383::run($l5, $l16 - $l17, $l13, ($l16 + $t23) + $l17, $l13)) & 1) === 0))) { goto B43; }
B44:
if (((F2084::run($l4, $l1)) & 1)) { goto B43; }
$l18 = (namespace\__loadI64($l0 + 2888));
if ((($l18 === 0))) { goto B83; }
$l1 = (namespace\__loadI32($l0 + 2880));
if ((((namespace\__loadI64($l0 + 2896)) !== 0))) { goto B90; }
namespace\__store24($l6 + 1000, 0, $l18, $l1);
F746::run(($l6 + 1000) & 0xFFFFFFFF, $l18, $l18, 2388262963);
$l1 = (namespace\__loadI32($l6 + 1000));
$l18 = (namespace\__loadI64($l6 + 1008));
namespace\__store24($l0 + 2880, (namespace\__loadI64($l6 + 1016)), $l18, $l1);
B90:
$t36 = namespace\__loadI32($l0 + 656);
if (((((F2231::run($l1, $l9, $l8, $t36, $l11, $l14, $l3, $l15)) & 1) === 0))) { goto B43; }
goto B42;
B83:
$t39 = namespace\__loadI32($l0 + 656);
if (((F2231::run($l0, $l9, $l8, $t39, $l11, $l14, $l3, $l15)) & 1)) { goto B42; }
B43:
F1222::run(($l6 + 632) & 0xFFFFFFFF, $l11, $l14);
namespace\__storeF64($l6 + 856, $l15);
F1382::run(($l6 + 312) & 0xFFFFFFFF, ($l6 + 632) & 0xFFFFFFFF, $l5, $l4);
if ((((namespace\__loadI328U($l6 + 312)) === 0))) { goto B42; }
namespace\__copy($__bloodpdfEngineM, $l6, $l12, 312);
F1596::run($l4, $l6);
F1413::run($l10, $l6);
F2332::run($l0, $l2, $l3);
B42:
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
}
B16:
$__bloodpdfEngineG0 = ($l6 + 1024) & 0xFFFFFFFF;
}
}
