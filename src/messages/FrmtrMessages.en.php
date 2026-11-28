<?php

declare (strict_types=1);

namespace pvc\frmtr\messages;

return [
    'true_false' => '{true_false, select,
        true {true}
        false {false}
        other {true} 
    }',

    'yes_no' => '{true_false, select, 
        true {yes}
        false {no}
        other {yes}
    }',

    '1_0' => '{true_false, select, 
        true {1}
        false {0}
        other {1}
    }',

    'null_translated' => 'null',
    'null_empty'      => '',
    'null_zero'       => '0',

    /**
     * @see https://www.php.net/manual/en/resource.php for a list of resource types
     */
    'resource'        => '{resource, select,
        stream {stream}
        other {unknown resource type}
    }',

    'closed_resource' => '(closed resource)'


];
