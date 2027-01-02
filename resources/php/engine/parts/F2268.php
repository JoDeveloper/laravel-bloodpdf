<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2268 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = ($__bloodpdfEngineG0 - 464) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadI6432U($l1 + 288));
$l5 = (($l4 & 0xFFFFFFFF)) & 255;
if ((($l5 === 0))) { goto B4; }
$t2 = namespace\__loadI648U((($l1 + 292) & 0xFFFFFFFF));
$t3 = namespace\__loadI328U($l1 + 296);
$t4 = ((int)(namespace\__ltu64(($l4 | ($t2 << (32 & 63))), 1095216660480))) & ((int)(($l5 === 1)));
$l5 = $t3;
if (((($t4 | ((int)((($l5 & 255) !== 255)))) === 0))) { goto B4; }
if (((((namespace\__loadI328U($l2 + 490)) & 1) === 0))) { goto B4; }
if (((($l5 & 255) === 0))) { goto B4; }
if (((namespace\__loadI328U($l2 + 489)))) { goto B4; }
namespace\__copy($__bloodpdfEngineM, $l3, $l1, 464);
F1635::run($l3);
namespace\__storeI32($l3 + 289, 0);
namespace\__storeI328($l3 + 288, 0);
namespace\__storeI64($l3 + 264, 0);
$t11 = namespace\f69($l0, 464, 2002572527);
namespace\__copy($__bloodpdfEngineM, $t11, $l3, 464);
if ((((namespace\__loadI64($l1 + 376)) < 1))) { goto B31; }
namespace\f64(($l1 + 360) & 0xFFFFFFFF);
B31:
namespace\__storeI64($l1 + 364, 0);
namespace\__storeI32($l1 + 360, 1098293);
namespace\__storeI64($l1 + 372, 0);
namespace\__storeI32($l1 + 380, 0);
namespace\__storeI32($l1 + 293, 0);
B4:
$t14 = namespace\f69($l0, 464, 2002572527);
namespace\__copy($__bloodpdfEngineM, $t14, $l1, 464);
$__bloodpdfEngineG0 = ($l3 + 464) & 0xFFFFFFFF;
}
}
