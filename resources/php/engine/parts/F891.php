<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F891 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l4 = 0.0;
$l5 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F892::run($l3, $l1, $l2);
if ((((namespace\__loadI328U($l3)) !== 1))) { goto B8; }
$l4 = (namespace\__loadF64($l3 + 16));
$l5 = (namespace\__loadF64($l3 + 8));
$t5 = ((namespace\__loadI328U($l3 + 24)) + 4294967295) & 0xFFFFFFFF;
if ($t5 === 0) { goto B19; } elseif ($t5 === 1) { goto B18; } elseif ($t5 === 2) { goto B17; } else { goto B16; }
B19:
namespace\__storeI64($l0 + 16, 0);
namespace\__storeF64($l0 + 8, $l5);
namespace\__storeI328($l0, 1);
goto B7;
B18:
namespace\__storeF64($l0 + 16, $l4);
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI328($l0, 1);
goto B7;
B17:
namespace\__storeF64($l0 + 16, $l4);
namespace\__storeF64($l0 + 8, $l5);
namespace\__storeI328($l0, 1);
goto B7;
B16:
namespace\__storeI328($l0, 0);
goto B7;
B8:
namespace\__storeI328($l0, 0);
B7:
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
