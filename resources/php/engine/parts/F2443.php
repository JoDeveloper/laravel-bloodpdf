<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2443 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l5 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 3136) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l1 = ($l1 + 472) & 0xFFFFFFFF;
F544::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l2);
namespace\__storeI64($l4 + 2704, 0);
namespace\__storeI32($l4 + 3032, 0);
namespace\__storeI64($l4 + 2711, 0);
namespace\__storeI64($l4 + 2720, 0);
namespace\__storeI64($l4 + 2727, 0);
namespace\__storeI64($l4 + 2736, 0);
namespace\__storeI64($l4 + 2743, 0);
namespace\__storeI64($l4 + 2752, 0);
namespace\__storeI64($l4 + 2759, 0);
if (((($l3 & 1) === 0))) { goto B16; }
namespace\__storeI328($l4 + 3046, 1);
B16:
$l5 = (namespace\__loadF64($l4 + 2832));
$l1 = (F140::run($l1, ($l4 + 8) & 0xFFFFFFFF));
namespace\__storeF64($l0 + 8, $l5);
namespace\__storeI32($l0, $l1);
$__bloodpdfEngineG0 = ($l4 + 3136) & 0xFFFFFFFF;
}
}
