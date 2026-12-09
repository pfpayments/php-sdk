<?php
/**
 * PostFinance PHP SDK
 *
 * This library allows to interact with the PostFinance payment service.
 *
 * Copyright owner: Wallee AG
 * Website: https://www.postfinance.ch/en/private.html
 * Developer email: ecosystem-team@wallee.com
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *      http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */

namespace PostFinanceCheckout\Sdk\Model;

use \ArrayAccess;
use \PostFinanceCheckout\Sdk\ObjectSerializer;

/**
 * BalanceDetails model
 *
 * @category Class
 * @package     PostFinanceCheckout\Sdk
 * @author      PostFinance Ltd
 * @license     Apache-2.0
 * The Apache License, Version 2.0
 * See the full license at https://www.apache.org/licenses/LICENSE-2.0.txt
 * @version     5.3.0
 * @implements \ArrayAccess<string, mixed>
 */
class BalanceDetails implements ModelInterface, ArrayAccess, \JsonSerializable
{
    public const DISCRIMINATOR = null;

    /**
      * The original name of the model.
      *
      * @var string
      */
    protected static $openAPIModelName = 'BalanceDetails';

    /**
      * Array of property to type mappings. Used for (de)serialization
      *
      * @var string[]
      */
    protected static $openAPITypes = [
        'refund_reserve_amount' => 'float',
        'available_amount' => 'float',
        'iban' => 'string',
        'name' => 'string',
        'reserve_amount' => 'float',
        'currency' => 'string',
        'id' => 'int',
        'state' => '\PostFinanceCheckout\Sdk\Model\CurrentAccountBalanceState',
        'type' => '\PostFinanceCheckout\Sdk\Model\CurrentAccountBalanceType',
        'payout_interval_days' => 'int',
        'minimum_payout_amount' => 'float',
        'closed_on' => '\DateTime',
        'automatic_payout_enabled' => 'bool',
        'last_payout_on' => '\DateTime',
        'payout_delay_days' => 'int',
        'created_on' => '\DateTime',
        'next_payout_on' => '\DateTime'
    ];

    /**
      * Array of property to format mappings. Used for (de)serialization
      *
      * @var string[]
      * @phpstan-var array<string, string|null>
      * @psalm-var array<string, string|null>
      */
    protected static $openAPIFormats = [
        'refund_reserve_amount' => null,
        'available_amount' => null,
        'iban' => null,
        'name' => null,
        'reserve_amount' => null,
        'currency' => null,
        'id' => 'int64',
        'state' => null,
        'type' => null,
        'payout_interval_days' => 'int32',
        'minimum_payout_amount' => null,
        'closed_on' => 'date-time',
        'automatic_payout_enabled' => null,
        'last_payout_on' => 'date-time',
        'payout_delay_days' => 'int32',
        'created_on' => 'date-time',
        'next_payout_on' => 'date-time'
    ];

    /**
      * Array of nullable properties. Used for (de)serialization
      *
      * @var boolean[]
      */
    protected static array $openAPINullables = [
        'refund_reserve_amount' => false,
        'available_amount' => false,
        'iban' => false,
        'name' => false,
        'reserve_amount' => false,
        'currency' => false,
        'id' => false,
        'state' => false,
        'type' => false,
        'payout_interval_days' => false,
        'minimum_payout_amount' => false,
        'closed_on' => false,
        'automatic_payout_enabled' => false,
        'last_payout_on' => false,
        'payout_delay_days' => false,
        'created_on' => false,
        'next_payout_on' => false
    ];

    /**
      * If a nullable field gets set to null, insert it here
      *
      * @var boolean[]
      */
    protected array $openAPINullablesSetToNull = [];

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @return array
     */
    public static function openAPITypes()
    {
        return self::$openAPITypes;
    }

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @return array
     */
    public static function openAPIFormats()
    {
        return self::$openAPIFormats;
    }

    /**
     * Array of nullable properties
     *
     * @return array
     */
    protected static function openAPINullables(): array
    {
        return self::$openAPINullables;
    }

    /**
     * Array of nullable field names deliberately set to null
     *
     * @return boolean[]
     */
    private function getOpenAPINullablesSetToNull(): array
    {
        return $this->openAPINullablesSetToNull;
    }

    /**
     * Setter - Array of nullable field names deliberately set to null
     *
     * @param boolean[] $openAPINullablesSetToNull
     */
    private function setOpenAPINullablesSetToNull(array $openAPINullablesSetToNull): void
    {
        $this->openAPINullablesSetToNull = $openAPINullablesSetToNull;
    }

    /**
     * Checks if a property is nullable
     *
     * @param string $property
     * @return bool
     */
    public static function isNullable(string $property): bool
    {
        return self::openAPINullables()[$property] ?? false;
    }

    /**
     * Checks if a nullable property is set to null.
     *
     * @param string $property
     * @return bool
     */
    public function isNullableSetToNull(string $property): bool
    {
        return in_array($property, $this->getOpenAPINullablesSetToNull(), true);
    }

    /**
     * Array of attributes where the key is the local name,
     * and the value is the original name
     *
     * @var string[]
     */
    protected static $attributeMap = [
        'refund_reserve_amount' => 'refundReserveAmount',
        'available_amount' => 'availableAmount',
        'iban' => 'iban',
        'name' => 'name',
        'reserve_amount' => 'reserveAmount',
        'currency' => 'currency',
        'id' => 'id',
        'state' => 'state',
        'type' => 'type',
        'payout_interval_days' => 'payoutIntervalDays',
        'minimum_payout_amount' => 'minimumPayoutAmount',
        'closed_on' => 'closedOn',
        'automatic_payout_enabled' => 'automaticPayoutEnabled',
        'last_payout_on' => 'lastPayoutOn',
        'payout_delay_days' => 'payoutDelayDays',
        'created_on' => 'createdOn',
        'next_payout_on' => 'nextPayoutOn'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'refund_reserve_amount' => 'setRefundReserveAmount',
        'available_amount' => 'setAvailableAmount',
        'iban' => 'setIban',
        'name' => 'setName',
        'reserve_amount' => 'setReserveAmount',
        'currency' => 'setCurrency',
        'id' => 'setId',
        'state' => 'setState',
        'type' => 'setType',
        'payout_interval_days' => 'setPayoutIntervalDays',
        'minimum_payout_amount' => 'setMinimumPayoutAmount',
        'closed_on' => 'setClosedOn',
        'automatic_payout_enabled' => 'setAutomaticPayoutEnabled',
        'last_payout_on' => 'setLastPayoutOn',
        'payout_delay_days' => 'setPayoutDelayDays',
        'created_on' => 'setCreatedOn',
        'next_payout_on' => 'setNextPayoutOn'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'refund_reserve_amount' => 'getRefundReserveAmount',
        'available_amount' => 'getAvailableAmount',
        'iban' => 'getIban',
        'name' => 'getName',
        'reserve_amount' => 'getReserveAmount',
        'currency' => 'getCurrency',
        'id' => 'getId',
        'state' => 'getState',
        'type' => 'getType',
        'payout_interval_days' => 'getPayoutIntervalDays',
        'minimum_payout_amount' => 'getMinimumPayoutAmount',
        'closed_on' => 'getClosedOn',
        'automatic_payout_enabled' => 'getAutomaticPayoutEnabled',
        'last_payout_on' => 'getLastPayoutOn',
        'payout_delay_days' => 'getPayoutDelayDays',
        'created_on' => 'getCreatedOn',
        'next_payout_on' => 'getNextPayoutOn'
    ];

    /**
     * Array of attributes where the key is the local name,
     * and the value is the original name
     *
     * @return array
     */
    public static function attributeMap()
    {
        return self::$attributeMap;
    }

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @return array
     */
    public static function setters()
    {
        return self::$setters;
    }

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @return array
     */
    public static function getters()
    {
        return self::$getters;
    }

    /**
     * The original name of the model.
     *
     * @return string
     */
    public function getModelName()
    {
        return self::$openAPIModelName;
    }


    /**
     * Associative array for storing property values
     *
     * @var mixed[]
     */
    protected $container = [];

    /**
     * Constructor
     *
     * @param mixed[]|null $data Associated array of property values
     *                      initializing the model
     */
    public function __construct(?array $data = null)
    {
        $this->setIfExists('refund_reserve_amount', $data ?? [], null);
        $this->setIfExists('available_amount', $data ?? [], null);
        $this->setIfExists('iban', $data ?? [], null);
        $this->setIfExists('name', $data ?? [], null);
        $this->setIfExists('reserve_amount', $data ?? [], null);
        $this->setIfExists('currency', $data ?? [], null);
        $this->setIfExists('id', $data ?? [], null);
        $this->setIfExists('state', $data ?? [], null);
        $this->setIfExists('type', $data ?? [], null);
        $this->setIfExists('payout_interval_days', $data ?? [], null);
        $this->setIfExists('minimum_payout_amount', $data ?? [], null);
        $this->setIfExists('closed_on', $data ?? [], null);
        $this->setIfExists('automatic_payout_enabled', $data ?? [], null);
        $this->setIfExists('last_payout_on', $data ?? [], null);
        $this->setIfExists('payout_delay_days', $data ?? [], null);
        $this->setIfExists('created_on', $data ?? [], null);
        $this->setIfExists('next_payout_on', $data ?? [], null);
    }

    /**
    * Sets $this->container[$variableName] to the given data or to the given default Value; if $variableName
    * is nullable and its value is set to null in the $fields array, then mark it as "set to null" in the
    * $this->openAPINullablesSetToNull array
    *
    * @param string $variableName
    * @param array  $fields
    * @param mixed  $defaultValue
    */
    private function setIfExists(string $variableName, array $fields, $defaultValue): void
    {
        if (self::isNullable($variableName) && array_key_exists($variableName, $fields) && is_null($fields[$variableName])) {
            $this->openAPINullablesSetToNull[] = $variableName;
        }

        $this->container[$variableName] = $fields[$variableName] ?? $defaultValue;
    }

    /**
     * Show all the invalid properties with reasons.
     *
     * @return array invalid properties with reasons
     */
    public function listInvalidProperties()
    {
        $invalidProperties = [];

        return $invalidProperties;
    }

    /**
     * Validate all the properties in the model
     * return true if all passed
     *
     * @return bool True if all properties are valid
     */
    public function valid()
    {
        return count($this->listInvalidProperties()) === 0;
    }


    /**
     * Gets refund_reserve_amount
     *
     * @return float|null
     */
    public function getRefundReserveAmount()
    {
        return $this->container['refund_reserve_amount'];
    }

    /**
     * Sets refund_reserve_amount
     *
     * @param float|null $refund_reserve_amount The amount kept in the balance to cover refunds. It is not paid out.
     *
     * @return self
     */
    public function setRefundReserveAmount($refund_reserve_amount)
    {
        if (is_null($refund_reserve_amount)) {
            throw new \InvalidArgumentException('non-nullable refund_reserve_amount cannot be null');
        }
        $this->container['refund_reserve_amount'] = $refund_reserve_amount;

        return $this;
    }

    /**
     * Gets available_amount
     *
     * @return float|null
     */
    public function getAvailableAmount()
    {
        return $this->container['available_amount'];
    }

    /**
     * Sets available_amount
     *
     * @param float|null $available_amount The funds available in the balance, which are included in the next payout according to the payout settings.
     *
     * @return self
     */
    public function setAvailableAmount($available_amount)
    {
        if (is_null($available_amount)) {
            throw new \InvalidArgumentException('non-nullable available_amount cannot be null');
        }
        $this->container['available_amount'] = $available_amount;

        return $this;
    }

    /**
     * Gets iban
     *
     * @return string|null
     */
    public function getIban()
    {
        return $this->container['iban'];
    }

    /**
     * Sets iban
     *
     * @param string|null $iban The IBAN of the bank account payouts are sent to, if one is linked.
     *
     * @return self
     */
    public function setIban($iban)
    {
        if (is_null($iban)) {
            throw new \InvalidArgumentException('non-nullable iban cannot be null');
        }
        $this->container['iban'] = $iban;

        return $this;
    }

    /**
     * Gets name
     *
     * @return string|null
     */
    public function getName()
    {
        return $this->container['name'];
    }

    /**
     * Sets name
     *
     * @param string|null $name The name of the balance.
     *
     * @return self
     */
    public function setName($name)
    {
        if (is_null($name)) {
            throw new \InvalidArgumentException('non-nullable name cannot be null');
        }
        $this->container['name'] = $name;

        return $this;
    }

    /**
     * Gets reserve_amount
     *
     * @return float|null
     */
    public function getReserveAmount()
    {
        return $this->container['reserve_amount'];
    }

    /**
     * Sets reserve_amount
     *
     * @param float|null $reserve_amount The funds held back as a rolling reserve and released after the holding period. They are not part of the available amount. Not set for other balance types than the current balance.
     *
     * @return self
     */
    public function setReserveAmount($reserve_amount)
    {
        if (is_null($reserve_amount)) {
            throw new \InvalidArgumentException('non-nullable reserve_amount cannot be null');
        }
        $this->container['reserve_amount'] = $reserve_amount;

        return $this;
    }

    /**
     * Gets currency
     *
     * @return string|null
     */
    public function getCurrency()
    {
        return $this->container['currency'];
    }

    /**
     * Sets currency
     *
     * @param string|null $currency The currency of the balance.
     *
     * @return self
     */
    public function setCurrency($currency)
    {
        if (is_null($currency)) {
            throw new \InvalidArgumentException('non-nullable currency cannot be null');
        }
        $this->container['currency'] = $currency;

        return $this;
    }

    /**
     * Gets id
     *
     * @return int|null
     */
    public function getId()
    {
        return $this->container['id'];
    }

    /**
     * Sets id
     *
     * @param int|null $id A unique identifier for the balance.
     *
     * @return self
     */
    public function setId($id)
    {
        if (is_null($id)) {
            throw new \InvalidArgumentException('non-nullable id cannot be null');
        }
        $this->container['id'] = $id;

        return $this;
    }

    /**
     * Gets state
     *
     * @return \PostFinanceCheckout\Sdk\Model\CurrentAccountBalanceState|null
     */
    public function getState()
    {
        return $this->container['state'];
    }

    /**
     * Sets state
     *
     * @param \PostFinanceCheckout\Sdk\Model\CurrentAccountBalanceState|null $state state
     *
     * @return self
     */
    public function setState($state)
    {
        if (is_null($state)) {
            throw new \InvalidArgumentException('non-nullable state cannot be null');
        }
        $this->container['state'] = $state;

        return $this;
    }

    /**
     * Gets type
     *
     * @return \PostFinanceCheckout\Sdk\Model\CurrentAccountBalanceType|null
     */
    public function getType()
    {
        return $this->container['type'];
    }

    /**
     * Sets type
     *
     * @param \PostFinanceCheckout\Sdk\Model\CurrentAccountBalanceType|null $type type
     *
     * @return self
     */
    public function setType($type)
    {
        if (is_null($type)) {
            throw new \InvalidArgumentException('non-nullable type cannot be null');
        }
        $this->container['type'] = $type;

        return $this;
    }

    /**
     * Gets payout_interval_days
     *
     * @return int|null
     */
    public function getPayoutIntervalDays()
    {
        return $this->container['payout_interval_days'];
    }

    /**
     * Sets payout_interval_days
     *
     * @param int|null $payout_interval_days The number of days between two automatic payouts. Not set when no payout schedule is configured for the balance.
     *
     * @return self
     */
    public function setPayoutIntervalDays($payout_interval_days)
    {
        if (is_null($payout_interval_days)) {
            throw new \InvalidArgumentException('non-nullable payout_interval_days cannot be null');
        }
        $this->container['payout_interval_days'] = $payout_interval_days;

        return $this;
    }

    /**
     * Gets minimum_payout_amount
     *
     * @return float|null
     */
    public function getMinimumPayoutAmount()
    {
        return $this->container['minimum_payout_amount'];
    }

    /**
     * Sets minimum_payout_amount
     *
     * @param float|null $minimum_payout_amount The minimum amount required for an automatic payout. Not set when no minimum is configured for the balance currency.
     *
     * @return self
     */
    public function setMinimumPayoutAmount($minimum_payout_amount)
    {
        if (is_null($minimum_payout_amount)) {
            throw new \InvalidArgumentException('non-nullable minimum_payout_amount cannot be null');
        }
        $this->container['minimum_payout_amount'] = $minimum_payout_amount;

        return $this;
    }

    /**
     * Gets closed_on
     *
     * @return \DateTime|null
     */
    public function getClosedOn()
    {
        return $this->container['closed_on'];
    }

    /**
     * Sets closed_on
     *
     * @param \DateTime|null $closed_on The date and time when the balance was closed.
     *
     * @return self
     */
    public function setClosedOn($closed_on)
    {
        if (is_null($closed_on)) {
            throw new \InvalidArgumentException('non-nullable closed_on cannot be null');
        }
        $this->container['closed_on'] = $closed_on;

        return $this;
    }

    /**
     * Gets automatic_payout_enabled
     *
     * @return bool|null
     */
    public function getAutomaticPayoutEnabled()
    {
        return $this->container['automatic_payout_enabled'];
    }

    /**
     * Sets automatic_payout_enabled
     *
     * @param bool|null $automatic_payout_enabled Whether the balance is paid out automatically.
     *
     * @return self
     */
    public function setAutomaticPayoutEnabled($automatic_payout_enabled)
    {
        if (is_null($automatic_payout_enabled)) {
            throw new \InvalidArgumentException('non-nullable automatic_payout_enabled cannot be null');
        }
        $this->container['automatic_payout_enabled'] = $automatic_payout_enabled;

        return $this;
    }

    /**
     * Gets last_payout_on
     *
     * @return \DateTime|null
     */
    public function getLastPayoutOn()
    {
        return $this->container['last_payout_on'];
    }

    /**
     * Sets last_payout_on
     *
     * @param \DateTime|null $last_payout_on The date and time of the last payout.
     *
     * @return self
     */
    public function setLastPayoutOn($last_payout_on)
    {
        if (is_null($last_payout_on)) {
            throw new \InvalidArgumentException('non-nullable last_payout_on cannot be null');
        }
        $this->container['last_payout_on'] = $last_payout_on;

        return $this;
    }

    /**
     * Gets payout_delay_days
     *
     * @return int|null
     */
    public function getPayoutDelayDays()
    {
        return $this->container['payout_delay_days'];
    }

    /**
     * Sets payout_delay_days
     *
     * @param int|null $payout_delay_days The number of days funds are held before they are included in a payout.
     *
     * @return self
     */
    public function setPayoutDelayDays($payout_delay_days)
    {
        if (is_null($payout_delay_days)) {
            throw new \InvalidArgumentException('non-nullable payout_delay_days cannot be null');
        }
        $this->container['payout_delay_days'] = $payout_delay_days;

        return $this;
    }

    /**
     * Gets created_on
     *
     * @return \DateTime|null
     */
    public function getCreatedOn()
    {
        return $this->container['created_on'];
    }

    /**
     * Sets created_on
     *
     * @param \DateTime|null $created_on The date and time when the balance was created.
     *
     * @return self
     */
    public function setCreatedOn($created_on)
    {
        if (is_null($created_on)) {
            throw new \InvalidArgumentException('non-nullable created_on cannot be null');
        }
        $this->container['created_on'] = $created_on;

        return $this;
    }

    /**
     * Gets next_payout_on
     *
     * @return \DateTime|null
     */
    public function getNextPayoutOn()
    {
        return $this->container['next_payout_on'];
    }

    /**
     * Sets next_payout_on
     *
     * @param \DateTime|null $next_payout_on The date and time of the next scheduled payout.
     *
     * @return self
     */
    public function setNextPayoutOn($next_payout_on)
    {
        if (is_null($next_payout_on)) {
            throw new \InvalidArgumentException('non-nullable next_payout_on cannot be null');
        }
        $this->container['next_payout_on'] = $next_payout_on;

        return $this;
    }
    /**
     * Returns true if offset exists. False otherwise.
     *
     * @param integer $offset Offset
     *
     * @return boolean
     */
    public function offsetExists($offset): bool
    {
        return isset($this->container[$offset]);
    }

    /**
     * Gets offset.
     *
     * @param integer $offset Offset
     *
     * @return mixed|null
     */
    #[\ReturnTypeWillChange]
    public function offsetGet($offset)
    {
        return $this->container[$offset] ?? null;
    }

    /**
     * Sets value based on offset.
     *
     * @param int|null $offset Offset
     * @param mixed    $value  Value to be set
     *
     * @return void
     */
    public function offsetSet($offset, $value): void
    {
        if (is_null($offset)) {
            $this->container[] = $value;
        } else {
            $this->container[$offset] = $value;
        }
    }

    /**
     * Unsets offset.
     *
     * @param integer $offset Offset
     *
     * @return void
     */
    public function offsetUnset($offset): void
    {
        unset($this->container[$offset]);
    }

    /**
     * Serializes the object to a value that can be serialized natively by json_encode().
     * @link https://www.php.net/manual/en/jsonserializable.jsonserialize.php
     *
     * @return mixed Returns data which can be serialized by json_encode(), which is a value
     * of any type other than a resource.
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize()
    {
       return ObjectSerializer::sanitizeForSerialization($this);
    }

    /**
     * Gets the string presentation of the object
     *
     * @return string
     */
    public function __toString()
    {
        return json_encode(
            ObjectSerializer::sanitizeForSerialization($this),
            JSON_PRETTY_PRINT
        );
    }

    /**
     * Gets a header-safe presentation of the object
     *
     * @return string
     */
    public function toHeaderValue()
    {
        return json_encode(ObjectSerializer::sanitizeForSerialization($this));
    }
}


