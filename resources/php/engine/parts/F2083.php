<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2083 {
public static function run($l0, $l1) {
if ((($l1 <= 127))) { goto B0; }
if ((($l1 > 2047))) { goto B3; }
namespace\f99($l0, ($l1 >> (6 & 31)) | 4294967232);
$l1 = ($l1 & 63) | 4294967168;
goto B0;
B3:
namespace\f99($l0, ($l1 >> (12 & 31)) | 4294967264);
namespace\f99($l0, (($l1 >> (6 & 31)) & 63) | 4294967168);
$l1 = ($l1 & 63) | 4294967168;
B0:
namespace\f99($l0, $l1);
}
}
