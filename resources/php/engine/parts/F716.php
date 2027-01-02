<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F716 {
public static function run($l0, $l1) {
$l1 = $l1 & 255;
if ((($l1 < 14))) { goto B1; }
namespace\f48(1759065916, 18);
namespace\__trap();
B1:
namespace\__storeI3216($l0 + 18, 0);
namespace\__storeI3216($l0 + 12, 1000);
namespace\__storeI32($l0 + 34, 3342236);
$l1 = (($l1 * 22) & 0xFFFFFFFF);
namespace\__storeI32($l0 + 20, (namespace\__loadI32((($l1 + 1218484) & 0xFFFFFFFF))));
namespace\__storeI32($l0 + 14, (namespace\__loadI32((($l1 + 1218480) & 0xFFFFFFFF))));
namespace\__storeI64($l0 + 24, (namespace\__loadI64((($l1 + 1218490) & 0xFFFFFFFF))));
namespace\__storeI3216($l0 + 32, (namespace\__loadI3216U((($l1 + 1218500) & 0xFFFFFFFF))));
namespace\__storeI32($l0 + 8, (namespace\__loadI3216S((($l1 + 1218498) & 0xFFFFFFFF))));
$t6 = namespace\__loadI3216S((($l1 + 1218488) & 0xFFFFFFFF));
namespace\__storeF64($l0, ((float)($t6 >= 0x80000000 ? $t6 - 0x100000000 : $t6)) * (0.5));
}
}
