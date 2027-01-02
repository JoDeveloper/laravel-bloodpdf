<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2151 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if ((((namespace\__loadI328U($l1 + 36)) !== 1))) { goto B7; }
$l4 = (namespace\__loadF64($l1 + 16));
$l5 = (namespace\__loadF64($l1));
if (((((int)(($l4 > $l5))) === 0))) { goto B7; }
$l6 = (namespace\__loadF64($l1 + 24));
if (((((int)(($l6 > (0.0)))) === 0))) { goto B7; }
namespace\__storeF64($l3 + 24, $l6);
namespace\__storeF64($l3 + 8, (namespace\__loadF64($l1 + 8)));
namespace\__storeF64($l3, $l5);
namespace\__storeF64($l3 + 16, $l4 - $l5);
F2148::run($l0, $l3, ($l1 + 32) & 0xFFFFFFFF, $l2);
B7:
namespace\__storeI328($l1 + 36, 0);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
