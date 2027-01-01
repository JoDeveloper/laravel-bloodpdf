<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2434 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
if (($l1 & 1)) { goto B5; }
namespace\__storeI32($l2 + 12, 4294967295);
if (((((F104::run(($l0 + 3024) & 0xFFFFFFFF, ($l2 + 12) & 0xFFFFFFFF)) & 1) === 0))) { goto B5; }
if ((((namespace\__loadI328U($l0 + 2708)) !== 2))) { goto B5; }
namespace\__storeI32($l2 + 8, 4285953654);
if (((((F104::run(($l0 + 2704) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF)) & 1) === 0))) { goto B5; }
$l1 = ($l0 + 2696) & 0xFFFFFFFF;
if (((((int)(((\abs(((namespace\__loadF64($l1)) + (-0.75)))) < (0.01)))) === 0))) { goto B5; }
if (((((F847::run(($l0 + 2712) & 0xFFFFFFFF, $l1)) & 1) === 0))) { goto B5; }
if (((((F847::run(($l0 + 2728) & 0xFFFFFFFF, $l1)) & 1) === 0))) { goto B5; }
$l3 = (F847::run(($l0 + 2744) & 0xFFFFFFFF, $l1));
B5:
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
}
}
