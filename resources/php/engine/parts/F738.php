<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F738 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0.0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 496) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\__storeF64($l0 + 3152, (namespace\__loadF64($l1 + 216)));
namespace\__storeF64($l0 + 3160, (namespace\__loadF64($l1 + 224)));
$l3 = (namespace\__loadF64($l1 + 200));
if (((((int)(($l3 > (0.0)))) === 0))) { goto B12; }
if (((((namespace\__loadI328U($l1 + 256)) & 1) === 0))) { goto B12; }
$t6 = namespace\f482($l0);
if (((((int)(($l3 > ($t6 + (0.02))))) === 0))) { goto B20; }
if (((namespace\__loadI328U($l0 + 3270)) & 1)) { goto B20; }
F485::run($l0);
B20:
namespace\__storeI328($l0 + 3270, 0);
namespace\__storeF64($l0 + 3144, (namespace\__loadF64($l0 + 3144)) + $l3);
B12:
if ((((namespace\__loadI328U($l1 + 260)) !== 1))) { goto B33; }
$l4 = (namespace\__loadI32($l1 + 248));
$l5 = $l4;
if ((((namespace\__loadI328U($l1 + 261)) !== 1))) { goto B40; }
F739::run(($l2 + 8) & 0xFFFFFFFF, ($l0 + 3000) & 0xFFFFFFFF);
if (((namespace\__loadI328U($l2 + 8)))) { goto B45; }
namespace\__copy($__bloodpdfEngineM, ($l2 + 256) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF, 240);
$l5 = (namespace\__loadI32($l2 + 484));
$l5 = (($l5 > $l4)) ? $l5 : $l4;
F740::run(($l2 + 256) & 0xFFFFFFFF);
goto B40;
B45:
$l5 = $l4;
B40:
$t19 = namespace\__loadF64($l1 + 152);
$t20 = namespace\__loadF64($l1 + 176);
$t21 = namespace\__loadI64($l1 + 184);
$t22 = namespace\__loadI32($l1 + 104);
$l6 = (namespace\__loadI64($l1 + 112));
$t24 = namespace\__loadF64($l1 + 192);
$t25 = namespace\__loadI328U($l1 + 257);
$t26 = namespace\__loadF64($l1 + 208);
$t27 = namespace\__loadI328U($l1 + 259);
F741::run($l0, $l1, $t19, $l4, $t20, $t21, (($l6 === 0)) ? 1299072 : $t22, $l6, $t24, $l3, $t25, $t26, $t27, $l5);
B33:
if ((((namespace\__loadI328U($l1 + 263)) !== 1))) { goto B70; }
namespace\__storeI32($l0 + 3232, (namespace\__loadI32($l1 + 252)));
namespace\__storeF64($l0 + 3176, (namespace\__loadF64($l1 + 232)));
namespace\__storeF64($l0 + 3184, (namespace\__loadF64($l1 + 240)));
B70:
$l4 = (namespace\__loadI328U($l1 + 262));
F742::run($l1);
if ((($l4 !== 1))) { goto B84; }
$l1 = (namespace\__loadI32($l0 + 3248));
if ((($l1 === 0))) { goto B84; }
namespace\__storeI32($l0 + 3248, ($l1 + 4294967295) & 0xFFFFFFFF);
B84:
$__bloodpdfEngineG0 = ($l2 + 496) & 0xFFFFFFFF;
}
}
