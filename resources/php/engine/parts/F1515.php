<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1515 {
public static function run($l0, $l1, $l2) {
$l3 = (F2571::run((namespace\__loadF64($l1)), $l2));
$l4 = (F2571::run((namespace\__loadF64($l1 + 8)), $l2));
$l5 = (F2571::run((namespace\__loadF64($l1 + 16)), $l2));
$l6 = (F2571::run((namespace\__loadF64($l1 + 24)), $l2));
$l7 = (F2571::run((namespace\__loadF32($l1 + 32)), $l2));
$l8 = (F2571::run((namespace\__loadF32($l1 + 36)), $l2));
$l9 = (namespace\__loadF32($l1 + 40));
$l10 = (namespace\__loadF32($l1 + 44));
namespace\__storeI64($l0 + 48, 0);
namespace\__storeF32($l0 + 40, namespace\__f32((F2571::run($l9, $l2))));
namespace\__storeF32($l0 + 36, namespace\__f32($l8));
namespace\__storeF32($l0 + 32, namespace\__f32($l7));
namespace\__storeF64($l0 + 24, $l6);
namespace\__storeF64($l0 + 16, $l5);
namespace\__storeF64($l0 + 8, $l4);
namespace\__storeF64($l0, $l3);
namespace\__storeI64($l0 + 56, 0);
namespace\__storeF32($l0 + 44, namespace\__f32((F2571::run($l10, $l2))));
}
}
