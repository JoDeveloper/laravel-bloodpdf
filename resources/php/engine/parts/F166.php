<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F166 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
$l8 = 0.0;
$l9 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l2 = $l2 & 1;
if ((($l2 === 0))) { goto B5; }
$l9 = (namespace\__loadF64($l1 + 288));
$l8 = (namespace\__loadF64($l1 + 280));
B5:
namespace\__storeI32($l0 + 104, $l3);
namespace\__storeF64($l0 + 80, $l7);
namespace\__storeF64($l0 + 24, $l9);
namespace\__storeF64($l0 + 16, $l8);
namespace\__storeF64($l0 + 8, $l6);
namespace\__storeF64($l0, $l5);
namespace\__storeI328($l0 + 120, $l2);
namespace\__storeI328($l0 + 121, $l4 & 1);
namespace\__storeI32($l0 + 108, (namespace\__loadI32($l1 + 328)));
namespace\__storeI64($l0 + 112, (namespace\__loadI64($l1 + 332)));
namespace\__storeF64($l0 + 96, (namespace\__loadF64($l1 + 304)));
namespace\__storeF64($l0 + 88, (namespace\__loadF64($l1 + 296)));
namespace\__storeF64($l0 + 72, (namespace\__loadF64($l1 + 256)));
namespace\__storeF64($l0 + 64, (namespace\__loadF64($l1 + 248)));
namespace\__storeF64($l0 + 56, (namespace\__loadF64($l1 + 240)));
namespace\__storeF64($l0 + 48, (namespace\__loadF64($l1 + 232)));
$l8 = (namespace\__loadF64($l1 + 216));
namespace\__storeF64($l0 + 32, $l8);
$l9 = (namespace\__loadF64($l1 + 224));
namespace\__storeF64($l0 + 40, (($l9 > (0.0))) ? $l9 : $l8);
}
}
