<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2668 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l4 = 0.0;
$l5 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F87::run(($l3 + 32) & 0xFFFFFFFF, $l1, $l2);
$l4 = (namespace\__loadF64($l3 + 40));
namespace\__storeF64($l3 + 8, $l4);
$l5 = (namespace\__loadF64($l3 + 32));
namespace\__storeF64($l3, $l5);
$t2 = namespace\__loadF64($l3 + 56);
namespace\__storeF64($l3 + 24, $l4 + $t2);
$t3 = namespace\__loadF64($l3 + 48);
namespace\__storeF64($l3 + 16, $l5 + $t3);
F602::run($l0, ($l1 + 112) & 0xFFFFFFFF, $l3);
$__bloodpdfEngineG0 = ($l3 + 64) & 0xFFFFFFFF;
}
}
