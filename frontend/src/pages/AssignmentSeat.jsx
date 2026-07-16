import { useState } from "react";
import {
  Button,
  Card,
  DatePicker,
  Form,
  Input,
  Select,
  Alert,
  Typography,
  Space,
  Spin,
} from "antd";
import dayjs from "dayjs";
import customParseFormat from "dayjs/plugin/customParseFormat";
import { checkVoucher, generateVoucher } from "../services/voucherService";

dayjs.extend(customParseFormat);

const aircraftOptions = [
  { value: "ATR", label: "ATR" },
  { value: "Airbus 320", label: "Airbus 320" },
  { value: "Boeing 737 Max", label: "Boeing 737 Max" },
];

function AssignmentSeat() {
  const [form] = Form.useForm();
  const [loading, setLoading] = useState(false);
  const [result, setResult] = useState(null);
  const [error, setError] = useState(null);

  const handleGenerate = async () => {
    setLoading(true);
    setResult(null);
    setError(null);

    try {
      const values = await form.validateFields();
      const date = values.date.format("YYYY-MM-DD");

      const check = await checkVoucher(values.flightNumber, date);

      if (check.exists) {
        setError(
          "Vouchers have already been generated for this flight and date.",
        );
        setLoading(false);
        return;
      }

      const gen = await generateVoucher({
        name: values.crewName,
        id: values.crewId,
        flightNumber: values.flightNumber,
        date,
        aircraft: values.aircraftType,
      });

      setResult(gen.data.seats);
    } catch (err) {
      if (err.response) {
        setError(
          err.response.data.message ||
            err.response.data.error ||
            "An error occurred.",
        );
      } else if (err.message) {
        setError(err.message);
      } else {
        setError("An unexpected error occurred.");
      }
    } finally {
      setLoading(false);
    }
  };

  return (
    <div style={{ maxWidth: 520, margin: "60px auto", padding: "0 16px" }}>
      <Typography.Title level={2} style={{ textAlign: "center" }}>
        Voucher Seat Assignment
      </Typography.Title>

      <Card>
        <Form form={form} layout="vertical" onFinish={handleGenerate}>
          <Form.Item
            name="crewName"
            label="Crew Name"
            rules={[{ required: true, message: "Please enter crew name" }]}
          >
            <Input placeholder="e.g. Sarah" />
          </Form.Item>

          <Form.Item
            name="crewId"
            label="Crew ID"
            rules={[{ required: true, message: "Please enter crew ID" }]}
          >
            <Input placeholder="e.g. 98123" />
          </Form.Item>

          <Form.Item
            name="flightNumber"
            label="Flight Number"
            rules={[{ required: true, message: "Please enter flight number" }]}
          >
            <Input placeholder="e.g. GA102" />
          </Form.Item>

          <Form.Item
            name="date"
            label="Flight Date"
            rules={[{ required: true, message: "Please select flight date" }]}
          >
            <DatePicker
              style={{ width: "100%" }}
              format="DD-MM-YYYY"
              placeholder="DD-MM-YYYY"
            />
          </Form.Item>

          <Form.Item
            name="aircraftType"
            label="Aircraft Type"
            rules={[{ required: true, message: "Please select aircraft type" }]}
          >
            <Select
              placeholder="Select aircraft type"
              options={aircraftOptions}
            />
          </Form.Item>

          <Form.Item>
            <Button
              type="primary"
              htmlType="submit"
              block
              size="large"
              loading={loading}
            >
              Generate Vouchers
            </Button>
          </Form.Item>
        </Form>
      </Card>

      {loading && (
        <div style={{ textAlign: "center", marginTop: 24 }}>
          <Spin size="large" />
        </div>
      )}

      {result && (
        <Card style={{ marginTop: 24, textAlign: "center" }} variant="outlined">
          <Typography.Title level={4}>Assigned Seats</Typography.Title>
          <Space size="large">
            {result.map((seat) => (
              <Typography.Text
                key={seat}
                style={{
                  fontSize: 28,
                  fontWeight: "bold",
                  background: "#f0f5ff",
                  padding: "12px 20px",
                  borderRadius: 8,
                  border: "1px solid #91caff",
                }}
              >
                {seat}
              </Typography.Text>
            ))}
          </Space>
        </Card>
      )}

      {error && (
        <Alert
          message="Error"
          description={error}
          type="error"
          showIcon
          style={{ marginTop: 24 }}
          closable
          onClose={() => setError(null)}
        />
      )}
    </div>
  );
}

export default AssignmentSeat;
